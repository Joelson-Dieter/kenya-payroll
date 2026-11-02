<x-app-layout>
    <style>
        .ea-edit-page {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 8px 16px 20px;
            color: #243943;
            font-size: 16px;
            line-height: 1.5;
            box-sizing: border-box;
        }

        .ea-edit-page *,
        .ea-edit-page *::before,
        .ea-edit-page *::after {
            box-sizing: border-box;
        }

        .ea-edit-page button,
        .ea-edit-page input,
        .ea-edit-page select,
        .ea-edit-page textarea {
            font-family: inherit;
            font-size: 16px;
        }

        .ea-edit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin: 0 0 16px;
        }

        .ea-edit-heading {
            min-width: 0;
        }

        .ea-edit-title {
            margin: 0;
            color: #0d4154;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.35;
        }

        .ea-edit-subtitle {
            margin: 4px 0 0;
            color: #667780;
            font-size: 16px;
        }

        .ea-edit-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .ea-edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.4;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease,
                        border-color .15s ease,
                        color .15s ease;
        }

        .ea-edit-btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
        }

        .ea-edit-btn-primary:hover {
            color: #fff;
            background: #092f3e;
            border-color: #092f3e;
        }

        .ea-edit-btn-secondary {
            color: #243943;
            background: #fff;
            border-color: #ccd6da;
        }

        .ea-edit-btn-secondary:hover {
            color: #0d4154;
            background: #f2f6f7;
            border-color: #0d4154;
        }

        .ea-edit-btn:focus-visible {
            outline: 2px solid #0d4154;
            outline-offset: 2px;
        }

        .ea-edit-card {
            width: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #dce5e8;
            border-radius: 7px;
        }

        .ea-edit-card-header {
            padding: 13px 16px;
            background: #f5f8f9;
            border-bottom: 1px solid #e5ebed;
        }

        .ea-edit-card-header h2 {
            margin: 0;
            color: #0d4154;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
        }

        .ea-edit-card-header p {
            margin: 3px 0 0;
            color: #667780;
            font-size: 16px;
        }

        .ea-edit-card-body {
            width: 100%;
            padding: 16px;
        }

        .ea-edit-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            padding-top: 14px;
            margin-top: 16px;
            border-top: 1px solid #e5ebed;
        }

        .ea-edit-error {
            margin-bottom: 14px;
            padding: 12px 15px;
            color: #922b21;
            background: #fff4f2;
            border: 1px solid #f0c9c4;
            border-radius: 6px;
            font-size: 16px;
        }

        .ea-edit-error ul {
            margin: 5px 0 0;
            padding-left: 22px;
        }

        .ea-edit-error li {
            margin-top: 2px;
        }

        .ea-edit-success {
            margin-bottom: 14px;
            padding: 12px 15px;
            color: #17633c;
            background: #eef8f1;
            border: 1px solid #cce7d6;
            border-radius: 6px;
            font-size: 16px;
        }

        .ea-edit-card-body label {
            color: #344c55;
            font-size: 16px;
            font-weight: 600;
        }

        .ea-edit-card-body input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        .ea-edit-card-body select,
        .ea-edit-card-body textarea {
            width: 100%;
            max-width: 100%;
            color: #243943;
            font-size: 16px;
        }

        .ea-edit-card-body input:focus,
        .ea-edit-card-body select:focus,
        .ea-edit-card-body textarea:focus {
            border-color: #0d4154;
            outline-color: #0d4154;
        }

        .ea-edit-card-body input:disabled,
        .ea-edit-card-body select:disabled,
        .ea-edit-card-body textarea:disabled {
            cursor: not-allowed;
            background: #f2f5f6;
            color: #667780;
        }

        .ea-edit-card-body .text-red-500,
        .ea-edit-card-body .text-red-600,
        .ea-edit-card-body .text-red-700 {
            color: #b42318;
        }

        .ea-edit-card-body .border-red-500,
        .ea-edit-card-body .border-red-600 {
            border-color: #b42318;
        }

        @media (max-width: 700px) {
            .ea-edit-page {
                padding: 8px 10px 16px;
            }

            .ea-edit-title {
                font-size: 22px;
            }

            .ea-edit-header {
                align-items: flex-start;
            }

            .ea-edit-actions {
                width: 100%;
            }

            .ea-edit-actions .ea-edit-btn {
                flex: 1;
            }

            .ea-edit-card-body {
                padding: 12px;
            }

            .ea-edit-card-header {
                padding: 12px;
            }

            .ea-edit-footer {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .ea-edit-footer .ea-edit-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .ea-edit-footer {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="ea-edit-page">
        <header class="ea-edit-header">
            <div class="ea-edit-heading">
                <h1 class="ea-edit-title">Edit Employee Assignment</h1>

                <p class="ea-edit-subtitle">
                    {{ $assignment->employee?->full_name ?? 'Employee unavailable' }}
                    &middot;
                    Assignment #{{ $assignment->id }}
                </p>
            </div>

            <div class="ea-edit-actions">
                <a
                    href="{{ route('employee-assignments.show', $assignment) }}"
                    class="ea-edit-btn ea-edit-btn-secondary"
                >
                    <span aria-hidden="true">&larr;</span>
                    Back to Assignment
                </a>
            </div>
        </header>

        @if (session('success'))
            <div class="ea-edit-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="ea-edit-error" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="ea-edit-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <section class="ea-edit-card">
            <div class="ea-edit-card-header">
                <h2>Assignment Details</h2>

                <p>
                    Update the employee's placement, salary and effective dates.
                    Ensure the dates reflect the actual employment arrangement.
                </p>
            </div>

            <div class="ea-edit-card-body">
                <form
                    method="POST"
                    action="{{ route('employee-assignments.update', $assignment) }}"
                >
                    @csrf
                    @method('PUT')

                    @include('employee-assignments._form', [
                        'assignment' => $assignment,
                        'submitLabel' => 'Save Changes',
                    ])

                    <div class="ea-edit-footer">
                        <a
                            href="{{ route('employee-assignments.show', $assignment) }}"
                            class="ea-edit-btn ea-edit-btn-secondary"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="ea-edit-btn ea-edit-btn-primary"
                        >
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
