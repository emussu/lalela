<style>
:root {
    --lakers-gold: #FDB927;
    --lakers-purple: #552583;
}

body {
    font-family: Arial, sans-serif;
    background: #f6f6f9;
    padding: 30px;
}

.container {
    max-width: 1100px;
    margin: auto;
}

/* ?? NEW TWO COLUMN LAYOUT */
.wrapper {
    display: flex;
    gap: 25px;
}

.left-panel {
    width: 40%;
}

.right-panel {
    width: 60%;
}

/* CARD */
.card {
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border-left: 6px solid var(--lakers-gold);
}

/* TEXT */
.title {
    font-size: 22px;
    color: var(--lakers-purple);
    font-weight: bold;
    margin-top: 15px;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
    line-height: 1.6;
}

/* PROGRESS */
.progress {
    height: 10px;
    background: #eee;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 25px;
}

.progress-bar {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--lakers-purple), var(--lakers-gold));
    transition: width 0.3s ease;
}

/* QUESTION */
.question {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.q-header {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
}

.q-number {
    background: var(--lakers-purple);
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: bold;
}

.q-text {
    font-weight: 600;
    font-size: 16px;
    color: #333;
}

/* RATING */
.rating {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.rating label {
    flex: 1;
    text-align: center;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 10px;
    cursor: pointer;
    background: #fff;
}

.rating input {
    display: none;
}

.rating input:checked + label {
    background: var(--lakers-purple);
    color: white;
}

/* 2 COLUMN OPTIONS */
.sentiment-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.sentiment-item input {
    display: none;
}

.sentiment-item label {
    display: block;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 10px;
    text-align: center;
    cursor: pointer;
    background: #fff;
}

.sentiment-item input:checked + label {
    background: var(--lakers-purple);
    color: white;
}

/* TEXT */
.text-input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ddd;
}

.btn {
    width: 100%;
    padding: 12px;
    background: var(--lakers-purple);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 20px;
}

/* IMAGE */
.banner-img {
    width: 100%;
    border-radius: 12px;
    margin-bottom: 15px;
}

/* ?? RESPONSIVE */
@media (max-width: 900px) {
    .wrapper {
        flex-direction: column;
    }

    .left-panel,
    .right-panel {
        width: 100%;
    }
}
</style>

<div class="container">

    <div class="wrapper">

        <!-- ================= LEFT PANEL ================= -->
        <div class="left-panel">

            <div class="card">

                {{-- IMAGE --}}
                @if(!empty($campaign->email_image))
                    <img src="{{ asset('storage/' . $campaign->email_image) }}"
                         class="banner-img">
                @endif

                {{-- TITLE --}}
                <div class="title">
                    {{ $campaign->email_title ?? $campaign->name ?? 'Survey' }}
                </div>

                {{-- DESCRIPTION --}}
                @if(!empty($campaign->email_description))
                    <div class="subtitle">
                        {{ $campaign->email_description }}
                    </div>
                @endif

            </div>

        </div>

        <!-- ================= RIGHT PANEL ================= -->
        <div class="right-panel">

            <div class="card">

                <!-- PROGRESS -->
                <div class="progress">
                    <div class="progress-bar" id="progressBar"></div>
                </div>

                <form method="POST" action="{{ url('/survey/submit/' . $recipient->id) }}">
                    @csrf
                    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

                    @foreach($questions as $index => $q)

                    @php
    $options = $q->predefined_options;

    // 1st decode
    $options = json_decode($options, true);

    // 2nd decode if still string
    if (is_string($options)) {
        $options = json_decode($options, true);
    }

    // fallback if still invalid
    if (!is_array($options)) {
        $options = !empty($q->predefined_options)
            ? explode(',', trim($q->predefined_options, '[]"'))
            : [];
    }
@endphp

                        <div class="question">

                            <div class="q-header">
                                <div class="q-number">{{ $index + 1 }}</div>
                                <div class="q-text">{{ $q->question_text }}</div>
                            </div>

                            {{-- RATING --}}
                            @if($q->question_type === 'rating')

                                <div class="rating">
                                    @if(!empty($options))
                                        @foreach($options as $opt)
                                            <div>
                                                <input type="radio"
                                                       name="q_{{ $q->id }}"
                                                       id="q{{ $q->id }}_{{ $opt }}"
                                                       value="{{ $opt }}"
                                                       onchange="updateProgress()">

                                                <label for="q{{ $q->id }}_{{ $opt }}">
                                                    {{ $opt }}
                                                </label>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            {{-- SENTIMENT --}}
                            @elseif(in_array($q->question_type, ['sentiment','boolean','percentage']))

                                <div class="sentiment-grid">
                                    @if(!empty($options))
                                        @foreach($options as $opt)
                                            <div class="sentiment-item">

                                                <input type="radio"
                                                       name="q_{{ $q->id }}"
                                                       id="q{{ $q->id }}_{{ $opt }}"
                                                       value="{{ $opt }}"
                                                       onchange="updateProgress()">

                                                <label for="q{{ $q->id }}_{{ $opt }}">
                                                    {{ $opt }}
                                                </label>

                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            @else

                                <input type="text"
                                       class="text-input"
                                       name="q_{{ $q->id }}"
                                       oninput="updateProgress()">

                            @endif

                        </div>

                    @endforeach

                    <button type="submit" class="btn">
                        Submit Survey
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
const totalQuestions = {{ count($questions) }};

function updateProgress() {

    let answered = 0;

    document.querySelectorAll('.question').forEach(q => {

        let inputs = q.querySelectorAll('input');
        let filled = false;

        inputs.forEach(i => {
            if ((i.type === 'radio' && i.checked) ||
                (i.type === 'text' && i.value.trim() !== '')) {
                filled = true;
            }
        });

        if (filled) answered++;
    });

    let percent = (answered / totalQuestions) * 100;
    document.getElementById('progressBar').style.width = percent + '%';
}
</script>