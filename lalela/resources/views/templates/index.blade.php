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

    .survey-card:hover {
        transform: translateY(-3px);
        transition: 0.2s;
    }

    .filter-bar {
        background: white;
        padding: 16px;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 6px solid var(--lakers-purple);
    }
</style>

<div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

        <div class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">

            <!-- HEADER -->
            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow lakers-card">
                <div>
                    <h2 class="text-2xl font-bold lakers-title">Surveys</h2>
                    <p class="text-gray-500 text-sm">Manage and filter all surveys</p>
                </div>

                <button class="px-4 py-2 rounded-lg lakers-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#createSurveyModal">
                    + Create Survey
                </button>
            </div>

            <!-- FILTER BAR -->
            <form method="GET" class="filter-bar grid grid-cols-1 md:grid-cols-6 gap-3">

                <!-- SEARCH -->
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="lakers-input col-span-2"
                       placeholder="Search survey...">

                <!-- FROM -->
                <input type="date"
                       name="from_date"
                       value="{{ request('from_date') }}"
                       class="lakers-input">

                <!-- TO -->
                <input type="date"
                       name="to_date"
                       value="{{ request('to_date') }}"
                       class="lakers-input">

                <!-- ENTERPRISE -->
                @if(auth()->user()->group_id == 1)
                    <select name="enterprise_id" class="lakers-select">
                        <option value="">All Enterprises</option>
                        @foreach(\App\Models\Enterprises::all() as $e)
                            <option value="{{ $e->id }}"
                                {{ request('enterprise_id') == $e->id ? 'selected' : '' }}>
                                {{ $e->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <!-- BUTTONS -->
                <div class="flex gap-2 col-span-1 md:col-span-1">
                    <button class="px-4 py-2 rounded-lg lakers-btn w-full">
                        Filter
                    </button>

                    <a href="{{ url()->current() }}"
                       class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 text-center w-full">
                        Reset
                    </a>
                </div>

            </form>

            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                @foreach($templates as $t)
                    <div class="bg-white rounded-xl shadow p-5 survey-card transition lakers-card">

                       <div class="mb-3 pb-2 border-b" style="border-color: rgba(85, 37, 131, 0.15);">

    <h3 class="text-xl font-extrabold tracking-wide"
        style="color: var(--lakers-purple);">
        {{ $t->name }}
    </h3>

    <div class="w-12 h-1 mt-2 rounded"
         style="background: var(--lakers-gold);">
    </div>

</div>

                        <p class="text-gray-500 text-sm mt-1">
                            {{ $t->description ?? 'No description provided' }}
                        </p>

                        <div class="mt-3 text-sm text-gray-600">
                            <p><strong>Questions:</strong> {{ $t->questions->count() }}</p>
                            <p><strong>Created:</strong> {{ $t->created_at->format('d M Y') }}</p>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <a href="{{ route('templates.edit', $t->id) }}"
                               class="px-3 py-1 rounded-lg bg-yellow-400 text-purple-900 font-semibold text-sm">
                                Edit
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>

        </div>

</div>
@endsection
@include('templates.modal-create')
<script>
let qIndex = 1;

// ➕ Add Question
function addQuestion() {
    let container = document.getElementById('questions-container');

    let html = `
    <div class="question-item border p-3 mb-2 position-relative">

        <button type="button"
                class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                onclick="removeQuestion(this)">
            ✕
        </button>

        <!-- QUESTION TEXT -->
        <input type="text"
               name="questions[${qIndex}][text]"
               class="form-control mb-2"
               placeholder="Enter your question here">

        <!-- QUESTION TYPE -->
        <select name="questions[${qIndex}][type]"
                class="form-control mb-2"
                onchange="updatePlaceholder(this)">

            <option value="rating">Rating (1 → 10: Low to High)</option>

            <option value="sentiment">Sentiment Scale (Very Negative → Very Positive)</option>

            <option value="percentage">Percentage (0% → 100%)</option>

            <option value="boolean">Boolean (False → True or No → Yes)</option>

            <option value="free_text">Free Text (Open Answer)</option>

        </select>

        <!-- OPTIONS -->
        <input type="text"
               name="questions[${qIndex}][options]"
               class="form-control"
               data-placeholder
               placeholder="Choose question type first">

    </div>
    `;

    container.insertAdjacentHTML('beforeend', html);
    qIndex++;
}

// ❌ Remove Question
function removeQuestion(button) {
    button.closest('.question-item').remove();
}

// 🔁 Update placeholder guidance
function updatePlaceholder(select) {
    let wrapper = select.closest('.question-item');
    let input = wrapper.querySelector('[data-placeholder]');

    let type = select.value;

    if (type === 'rating') {
        input.placeholder = "Example (low → high): 1,2,3,4,5,6,7,8,9,10";
    }

    else if (type === 'sentiment') {
        input.placeholder = "Example (low → high): Very Negative, Negative, Neutral, Positive, Very Positive";
    }

    else if (type === 'percentage') {
        input.placeholder = "Example: 0%, 25%, 50%, 75%, 100% (custom allowed)";
    }

    else if (type === 'boolean') {
        input.placeholder = "Example (low → high): False, True OR No, Yes";
    }

    else if (type === 'free_text') {
        input.placeholder = "No options needed (leave empty)";
    }
}
</script>

</script>
