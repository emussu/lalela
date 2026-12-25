@extends('dashboard.layout')

@section('content')
<style>
    :root {
        --lakers-gold: #FDB927;
        --lakers-purple: #552583;
    }

    .lakers-card {
        border-left: 6px solid var(--lakers-gold);
        border-radius: 14px;
    }

    .lakers-title {
        color: var(--lakers-purple);
    }

    .lakers-btn {
        background: var(--lakers-gold);
        color: var(--lakers-purple);
        font-weight: 600;
        transition: 0.2s;
    }

    .lakers-btn:hover {
        background: #e6a800;
        transform: translateY(-1px);
    }

    .lakers-btn-purple {
        background: var(--lakers-purple);
        color: white;
        font-weight: 600;
    }

    .lakers-btn-purple:hover {
        opacity: 0.9;
    }

    .lakers-input, .lakers-select {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px 12px;
        width: 100%;
        outline: none;
        transition: 0.2s;
        background: white;
    }

    .lakers-input:focus, .lakers-select:focus {
        border-color: var(--lakers-purple);
        box-shadow: 0 0 0 2px rgba(85, 37, 131, 0.15);
    }
</style>

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">
            <!-- HEADER -->
            <div class="bg-white p-4 rounded-xl shadow flex justify-between items-center lakers-card">
                <div>
                    <h2 class="text-2xl font-bold lakers-title">Edit Survey Template</h2>
                    <p class="text-sm text-gray-500">Update your survey questions and settings</p>
                </div>
            </div>

            <!-- FORM CARD -->
            <div class="bg-white p-6 rounded-xl shadow lakers-card">

                <form method="POST" action="{{ route('templates.update', $template->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- TEMPLATE INFO -->
                    <div class="space-y-4">

                        <div>
                            <label class="font-semibold text-sm">Survey Name</label>
                            <input type="text"
                                   name="name"
                                   value="{{ $template->name }}"
                                   class="lakers-input mt-1"
                                   required>
                        </div>

                        <div>
                            <label class="font-semibold text-sm">Description</label>
                            <textarea name="description"
                                      class="lakers-input mt-1"
                                      rows="3">{{ $template->description }}</textarea>
                        </div>
         <!-- INTRO MESSAGE -->
<div>
    <label class="font-semibold text-sm">
        Intro Message (Shown before first question)
    </label>
    <textarea name="intro_message"
              class="lakers-input mt-1"
              rows="3"
              placeholder="e.g. Please answer the following questions honestly...">{{ $template->intro_message }}</textarea>
</div>
                    </div>

                    <hr class="my-5">

                    <!-- QUESTIONS HEADER -->
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-bold lakers-title text-lg">Questions</h4>

                        <button type="button"
                                class="px-3 py-1 rounded-lg lakers-btn"
                                onclick="addQuestion()">
                            + Add Question
                        </button>
                    </div>

                    <!-- QUESTIONS -->
                    <div id="questions-container">

                        @foreach($template->questions as $i => $q)

                        @php
                            $options = is_array($q->predefined_options)
                                ? $q->predefined_options
                                : json_decode($q->predefined_options, true);

                            $optionsString = is_array($options)
                                ? implode(',', $options)
                                : '';
                        @endphp

                        <div class="question-item border rounded-lg p-3 mb-3 position-relative">

                            <!-- REMOVE -->
                            <button type="button"
                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                                    onclick="removeQuestion(this)">
                                ✕
                            </button>

                            <!-- QUESTION + TYPE -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">

                                <!-- QUESTION -->
                                <div class="md:col-span-2">
                                    <input type="text"
                                           name="questions[{{ $i }}][text]"
                                           value="{{ $q->question_text }}"
                                           class="lakers-input"
                                           placeholder="Enter your question">
                                </div>

                                <!-- TYPE -->
                                <div>
                                    <select name="questions[{{ $i }}][type]"
                                            class="lakers-input"
                                            onchange="updatePlaceholder(this)">

                                        <option value="rating" @selected($q->question_type=='rating')>
                                            Rating (1 → 10)
                                        </option>

                                        <option value="sentiment" @selected($q->question_type=='sentiment')>
                                            Sentiment (Very Negative → Very Positive)
                                        </option>

                                        <option value="percentage" @selected($q->question_type=='percentage')>
                                            Percentage (0% → 100%)
                                        </option>

                                        <option value="boolean" @selected($q->question_type=='boolean')>
                                            Boolean (Yes/No or True/False)
                                        </option>

                                        <option value="free_text" @selected($q->question_type=='free_text')>
                                            Free Text
                                        </option>

                                    </select>
                                </div>

                            </div>

                           @php
    $options = $q->predefined_options;

    // ensure we always end up with an array
    if (!is_array($options)) {
        $options = json_decode($options, true);
    }

    $options = is_array($options) ? $options : [];

    $optionsString = implode(',', $options);
@endphp

<!-- OPTIONS -->
<div class="mt-2">
    <input type="text"
           name="questions[{{ $i }}][options]"
           value="{{ $optionsString }}"
           class="lakers-input"
           data-placeholder
           placeholder="Select type to see format guide">
</div>
                        </div>
                        @endforeach

                    </div>

                    <!-- ACTION -->
                    <div class="flex justify-end mt-5">
                        <button class="px-5 py-2 rounded-lg lakers-btn-purple">
                            Update Survey
                        </button>
                    </div>

                </form>

            </div>

        </div>

</div>
@endsection
<script>
let qIndex = {{ $template->questions->count() }};

// ➕ Add Question
function addQuestion() {
    let container = document.getElementById('questions-container');

    let html = `
    <div class="question-item border rounded-lg p-3 mb-3 position-relative">

        <button type="button"
                class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                onclick="removeQuestion(this)">
            ✕
        </button>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center">

            <div class="md:col-span-2">
                <input type="text"
                       name="questions[${qIndex}][text]"
                       class="lakers-input"
                       placeholder="Enter your question">
            </div>

            <div>
                <select name="questions[${qIndex}][type]"
                        class="lakers-input"
                        onchange="updatePlaceholder(this)">

                    <option value="rating">Rating (1 → 10)</option>
                    <option value="sentiment">Sentiment</option>
                    <option value="percentage">Percentage</option>
                    <option value="boolean">Boolean</option>
                    <option value="free_text">Free Text</option>

                </select>
            </div>

        </div>

        <div class="mt-2">
            <input type="text"
                   name="questions[${qIndex}][options]"
                   class="lakers-input"
                   data-placeholder
                   placeholder="Select question type to see format guide">
        </div>

    </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    qIndex++;
}

// ❌ Remove Question
function removeQuestion(button) {
    button.closest('.question-item').remove();
}

// 🔁 Placeholder updates
function updatePlaceholder(select) {
    let wrapper = select.closest('.question-item');
    let input = wrapper.querySelector('[data-placeholder]');

    switch (select.value) {
        case 'rating':
            input.placeholder = "1,2,3,4,5,6,7,8,9,10";
            break;
        case 'sentiment':
            input.placeholder = "Very Negative, Negative, Neutral, Positive, Very Positive";
            break;
        case 'percentage':
            input.placeholder = "0%, 25%, 50%, 75%, 100%";
            break;
        case 'boolean':
            input.placeholder = "Yes, No OR True, False";
            break;
        case 'free_text':
            input.placeholder = "No options required";
            break;
    }
}
</script>