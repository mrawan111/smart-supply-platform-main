<!-- Tree Questionnaire Tab Content -->
<div class="tree-tab-wrapper">
    <div class="tree-content" id="tree-container">
        @if($currentTree)
            <!-- Progress Bar -->
            <div class="progress-section">
                <div class="progress-header">
                    <span class="progress-label">{{ translate_inc('progress') }}</span>
                    <span class="progress-count">{{ count($treeAnswers) }} / 30</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ min((count($treeAnswers) / 30) * 100, 100) }}%"></div>
                </div>
            </div>

            <!-- Question Card -->
            <div class="question-card">
                <div class="question-header">
                    <div class="question-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="question-text">
                        <h3 class="question-ar">{{ $currentTree->question_ar }}</h3>
                        <p class="question-en">{{ $currentTree->question_en }}</p>
                    </div>
                </div>

                <div class="question-body">
                    @if($currentTree->type === 'choice')
                        <!-- Multiple Choice Options -->
                        <div class="options-grid">
                            @foreach($currentTree->options as $option)
                                <button 
                                    wire:click="selectTreeOption({{ $option->id }})"
                                    class="option-btn"
                                >
                                    <div class="option-content">
                                        <div class="option-text">
                                            <span class="option-ar">{{ $option->option_ar }}</span>
                                            <span class="option-en">{{ $option->option_en }}</span>
                                        </div>
                                        <div class="option-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                    @elseif($currentTree->type === 'text')
                        <!-- Text Input -->
                        <form wire:submit.prevent="submitTextAnswer" class="input-form">
                            <div class="form-group">
                                <label class="form-label">{{ translate_inc('your_answer') }}</label>
                                <textarea 
                                    wire:model.defer="textAnswer"
                                    class="form-textarea"
                                    rows="3"
                                    placeholder="{{ translate_inc('type_your_answer') }}..."
                                    required
                                ></textarea>
                            </div>
                            <button type="submit" class="submit-btn">
                                <span>{{ translate_inc('next') }}</span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>
                        </form>

                    @elseif($currentTree->type === 'number')
                        <!-- Number Input -->
                        <form wire:submit.prevent="submitNumberAnswer" class="input-form">
                            <div class="form-group">
                                <label class="form-label">{{ translate_inc('enter_number') }}</label>
                                <input 
                                    type="number" 
                                    wire:model.defer="numberAnswer"
                                    class="form-input"
                                    placeholder="0"
                                    required
                                >
                            </div>
                            <button type="submit" class="submit-btn">
                                <span>{{ translate_inc('next') }}</span>
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Navigation Buttons -->
            @if(count($treeHistory) > 0)
                <button wire:click="goBackTree" class="back-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <span>{{ translate_inc('previous_question') }}</span>
                </button>
            @endif

        @else
            <!-- Completion State -->
            <div class="completion-card">
                <div class="completion-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="completion-title">{{ translate_inc('survey_completed') }}</h3>
                <p class="completion-text">{{ translate_inc('thank_you_survey') }}</p>
                
                @if(session('tree-completed'))
                    <div class="success-message">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('tree-completed') }}
                    </div>
                @endif
                
                <div class="completion-actions">
                    <button wire:click="completeTree" class="complete-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        {{ translate_inc('save_answers') }}
                    </button>
                    <button wire:click="resetTree" class="restart-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        {{ translate_inc('start_again') }}
                    </button>
                </div>
            </div>

            <!-- Answers Summary -->
            @if(count($treeAnswers) > 0)
                <div class="summary-card">
                    <h4 class="summary-title">{{ translate_inc('answers_summary') }}</h4>
                    <div class="summary-list">
                        @foreach($treeAnswers as $answer)
                            <div class="summary-item">
                                <div class="summary-question">{{ $answer['question_ar'] }}</div>
                                <div class="summary-answer">
                                    @if(isset($answer['answer_ar']))
                                        {{ $answer['answer_ar'] }}
                                    @else
                                        {{ $answer['answer'] }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

<style>
    .tree-tab-wrapper {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #f9fafb;
    }

    .tree-content {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Progress Section */
    .progress-section {
        background: white;
        border-radius: 0.75rem;
        padding: 1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .progress-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1f2937;
    }

    .progress-count {
        font-size: 0.875rem;
        font-weight: 600;
        color: #cd2a8f;
    }

    .progress-bar {
        height: 0.5rem;
        background: #e5e7eb;
        border-radius: 9999px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #cd2a8f 0%, #e94396 100%);
        border-radius: 9999px;
        transition: width 0.5s ease;
    }

    /* Question Card */
    .question-card {
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        animation: slideIn 0.3s ease-out;
    }

    .question-header {
        padding: 1.25rem;
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        gap: 1rem;
    }

    .question-icon {
        flex-shrink: 0;
        width: 3rem;
        height: 3rem;
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .question-icon svg {
        width: 1.5rem;
        height: 1.5rem;
    }

    .question-text {
        flex: 1;
    }

    .question-ar {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.5rem 0;
    }

    .question-en {
        font-size: 0.875rem;
        color: #6b7280;
        margin: 0;
    }

    .question-body {
        padding: 1.25rem;
    }

    /* Options Grid */
    .options-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .option-btn {
        width: 100%;
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        text-align: left;
    }

    .option-btn:hover {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        border-color: transparent;
        transform: translateX(-4px);
        box-shadow: 0 4px 12px rgba(205, 42, 143, 0.2);
    }

    .option-btn:hover .option-text {
        color: white;
    }

    .option-btn:hover .option-icon {
        color: white;
        transform: translateX(4px);
    }

    .option-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .option-text {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        transition: color 0.2s;
    }

    .option-ar {
        font-size: 0.9375rem;
        font-weight: 600;
        color: #1f2937;
    }

    .option-en {
        font-size: 0.8125rem;
        color: #6b7280;
    }

    .option-icon {
        flex-shrink: 0;
        width: 1.5rem;
        height: 1.5rem;
        color: #9ca3af;
        transition: all 0.2s;
    }

    .option-icon svg {
        width: 100%;
        height: 100%;
    }

    /* Input Forms */
    .input-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 0.75rem;
        font-size: 0.9375rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        outline: none;
        transition: all 0.2s;
        font-family: inherit;
    }

    .form-input:focus,
    .form-textarea:focus {
        border-color: #cd2a8f;
        box-shadow: 0 0 0 3px rgba(205, 42, 143, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 4rem;
    }

    .submit-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem 1.25rem;
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
        font-size: 0.9375rem;
        font-weight: 600;
        border: none;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(205, 42, 143, 0.2);
    }

    .submit-btn:hover {
        box-shadow: 0 4px 16px rgba(205, 42, 143, 0.3);
        transform: translateY(-2px);
    }

    .submit-btn svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Navigation Buttons */
    .back-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: #f3f4f6;
        color: #4b5563;
        font-size: 0.875rem;
        font-weight: 600;
        border: none;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .back-btn:hover {
        background: #e5e7eb;
        transform: translateX(-4px);
    }

    .back-btn svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Completion Card */
    .completion-card {
        background: white;
        border-radius: 0.75rem;
        padding: 2rem 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        text-align: center;
        animation: fadeIn 0.3s ease-out;
    }

    .completion-icon {
        width: 5rem;
        height: 5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
    }

    .completion-icon svg {
        width: 2.5rem;
        height: 2.5rem;
    }

    .completion-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.75rem 0;
    }

    .completion-text {
        font-size: 0.9375rem;
        color: #6b7280;
        margin: 0 0 1.5rem 0;
    }

    .success-message {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: #d1fae5;
        color: #065f46;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .success-message svg {
        width: 1.25rem;
        height: 1.25rem;
        flex-shrink: 0;
    }

    .completion-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .complete-btn,
    .restart-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem 1.25rem;
        font-size: 0.9375rem;
        font-weight: 600;
        border: none;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .complete-btn {
        background: linear-gradient(135deg, #cd2a8f 0%, #e94396 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(205, 42, 143, 0.2);
    }

    .complete-btn:hover {
        box-shadow: 0 4px 16px rgba(205, 42, 143, 0.3);
        transform: translateY(-2px);
    }

    .restart-btn {
        background: #f3f4f6;
        color: #4b5563;
    }

    .restart-btn:hover {
        background: #e5e7eb;
    }

    .complete-btn svg,
    .restart-btn svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Summary Card */
    .summary-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .summary-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 1rem 0;
    }

    .summary-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-height: 15rem;
        overflow-y: auto;
    }

    .summary-item {
        padding: 0.75rem;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
    }

    .summary-question {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.375rem;
    }

    .summary-answer {
        font-size: 0.8125rem;
        color: #6b7280;
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(1rem);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Scrollbar Styles */
    .tree-content::-webkit-scrollbar,
    .summary-list::-webkit-scrollbar {
        width: 6px;
    }

    .tree-content::-webkit-scrollbar-track,
    .summary-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .tree-content::-webkit-scrollbar-thumb,
    .summary-list::-webkit-scrollbar-thumb {
        background: #cd2a8f;
        border-radius: 10px;
    }

    .tree-content::-webkit-scrollbar-thumb:hover,
    .summary-list::-webkit-scrollbar-thumb:hover {
        background: #a82273;
    }
</style>