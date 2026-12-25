<div class="modal fade" id="createSurveyModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-xl overflow-hidden">

            <!-- HEADER -->
            <div class="modal-header text-white"
                 style="background: var(--lakers-purple);">

                <div>
                    <h5 class="mb-0 font-bold">Create Survey</h5>
                    <small class="opacity-75">Build a new survey template</small>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ url('templates') }}">
                @csrf

                <!-- BODY -->
                <div class="modal-body p-4 space-y-4">

                    <!-- SURVEY NAME -->
                    <div>
                        <label class="font-semibold text-sm">Survey Name</label>
                        <input type="text"
                               name="name"
                               class="form-control lakers-input mt-1"
                               placeholder="Enter survey name"
                               required>
                    </div>

                    <!-- DESCRIPTION -->
                    <div>
                        <label class="font-semibold text-sm">Description</label>
                        <textarea name="description"
                                  rows="3"
                                  class="form-control lakers-input mt-1"
                                  placeholder="Write a short description..."></textarea>
                    </div>

                    <!-- INTRO MESSAGE -->
                <div>
                    <label class="font-semibold text-sm">Intro Message (Shown before first question)</label>
                    <textarea name="intro_message"
                            rows="3"
                            class="form-control lakers-input mt-1"
                            placeholder="e.g. Please answer the following questions honestly..."></textarea>
                </div>

                    <!-- QUESTIONS HEADER -->
                    <div class="flex justify-between items-center mt-3">
                        <h6 class="font-bold text-lg"
                            style="color: var(--lakers-purple);">
                            Questions
                        </h6>

                        <button type="button"
                                class="px-3 py-1 rounded-lg lakers-btn text-sm"
                                onclick="addQuestion()">
                            + Add Question
                        </button>
                    </div>

                    <!-- QUESTIONS CONTAINER -->
                    <div id="questions-container">

                        <!-- QUESTION ITEM -->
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
                   name="questions[0][text]"
                   class="form-control lakers-input"
                   placeholder="Enter your question"
                   required>
        </div>

        <!-- TYPE -->
        <div>
            <select name="questions[0][type]"
                    class="form-control lakers-input"
                    onchange="updatePlaceholder(this)">

                <option value="rating">Rating (1 → 10)</option>

                <option value="sentiment">Sentiment (Very Negative → Very Positive)</option>

                <option value="percentage">Percentage (0% → 100%)</option>

                <option value="boolean">Boolean (Yes/No or True/False)</option>

                <option value="free_text">Free Text</option>

            </select>
        </div>

    </div>

    <!-- OPTIONS (GUIDED INPUT) -->
    <div class="mt-2">
        <input type="text"
               name="questions[0][options]"
               class="form-control lakers-input"
               placeholder="Select question type to see format guide"
               data-placeholder>
    </div>

</div>                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer bg-light d-flex justify-content-between">

                    <button type="button"
                            class="px-4 py-2 rounded-lg bg-gray-300"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button class="px-4 py-2 rounded-lg lakers-btn-purple">
                        Create Survey
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>