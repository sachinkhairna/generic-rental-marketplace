{{-- Global Select2 & jQuery Assets + Tailwind Theme Styling --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    /* Global Select2 Tailwind Theme */
    .select2-container {
        max-width: 100%;
        vertical-align: middle;
    }

    .select2-container--default .select2-selection--single {
        min-height: 42px;
        height: auto;
        padding: 4px 32px 4px 12px;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .select2-container--default.select2-compact .select2-selection--single {
        min-height: 38px;
        padding: 2px 30px 2px 10px;
    }

    .select2-container--default.select2-error .select2-selection--single,
    .select2-container--default.select2-error .select2-selection--multiple {
        border-color: #ef4444;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #111827;
        font-size: 0.875rem;
        line-height: 1.4;
        padding-left: 0;
        padding-right: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
    }

    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6b7280;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 8px;
        top: 0;
        width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear {
        color: #9ca3af;
        font-size: 1.1rem;
        font-weight: 600;
        margin-right: 6px;
        line-height: 1;
        height: auto;
        float: right;
    }

    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #ef4444;
    }

    /* Multi-select styling */
    .select2-container--default .select2-selection--multiple {
        min-height: 42px;
        padding: 4px 8px;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        background-color: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        border-radius: 0.375rem;
        padding: 2px 8px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 3px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #3b82f6;
        margin-right: 5px;
        border-right: 0;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #dc2626;
        background: transparent;
    }

    /* Focus & Open states */
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--multiple,
    .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        outline: none;
    }

    /* Disabled state */
    .select2-container--default.select2-container--disabled .select2-selection--single,
    .select2-container--default.select2-container--disabled .select2-selection--multiple {
        background-color: #f3f4f6;
        color: #6b7280;
        cursor: not-allowed;
    }

    /* Dropdown panel & search input */
    .select2-container--open {
        z-index: 9999 !important;
    }

    .select2-dropdown {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.12), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        z-index: 9999;
    }

    .select2-search--dropdown {
        padding: 8px;
        background-color: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field {
        width: 100%;
        padding: 7px 10px;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        font-size: 0.875rem;
        color: #111827;
        background-color: #ffffff;
        outline: none;
    }

    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.15);
    }

    /* Results list */
    .select2-results__option {
        padding: 8px 12px;
        font-size: 0.875rem;
        color: #374151;
    }

    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #2563eb;
        color: #ffffff;
    }

    .select2-container--default .select2-results__option--selected {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
    }

    .select2-results__message {
        color: #6b7280;
        font-size: 0.8125rem;
    }
</style>
