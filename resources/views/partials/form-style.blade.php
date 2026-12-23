{{-- Gaya bersama form transaksi --}}
@push('styles')
<style>
    .form-wrap { max-width: 980px; }
    .breadcrumb { font-size: 13px; color: var(--muted); margin-bottom: 14px; }
    .breadcrumb a { color: var(--yolk-dark); font-weight: 600; }

    .page-heading { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
    .page-heading .icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--yolk-soft); color: var(--yolk-dark);
        display: grid; place-items: center; font-size: 22px;
    }
    .page-heading h2 { font-size: 22px; font-weight: 800; }
    .page-heading p { font-size: 14px; color: var(--muted); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 24px; }
    .form-grid .full { grid-column: 1 / -1; }

    .field label.lbl { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
    .req { color: var(--danger); }
    .field input, .field select, .field textarea {
        width: 100%; height: 46px; padding: 0 14px;
        font: inherit; font-size: 15px; color: var(--text);
        background: var(--shell); border: 1px solid var(--border); border-radius: 10px;
        transition: .15s;
    }
    .field textarea { height: 90px; padding: 10px 14px; resize: vertical; }
    .field input:focus, .field select:focus, .field textarea:focus {
        outline: none; background: #fff; border-color: var(--yolk);
        box-shadow: 0 0 0 4px rgba(244,166,42,.18);
    }
    .field .is-invalid { border-color: var(--danger) !important; }
    .hint { font-size: 12px; color: var(--muted); margin-top: 5px; }
    .error { font-size: 13px; color: var(--danger); margin-top: 5px; }

    .kode-auto {
        display: flex; align-items: center; gap: 10px;
        height: 46px; padding: 0 14px;
        background: var(--yolk-soft); border: 1px dashed var(--yolk); border-radius: 10px;
    }
    .kode-auto i { color: var(--yolk-dark); }
    .kode-auto strong { font-size: 17px; letter-spacing: .05em; color: var(--barn); }
    .kode-auto .tag {
        margin-left: auto; font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .05em; color: var(--yolk-dark);
    }

    .radio-group { display: flex; gap: 10px; }
    .radio-group label {
        flex: 1; display: flex; align-items: center; gap: 8px; cursor: pointer;
        height: 46px; padding: 0 14px; border: 1px solid var(--border); border-radius: 10px; background: var(--shell);
        font-weight: 600; font-size: 14px;
    }
    .radio-group input { width: auto; height: auto; accent-color: var(--yolk-dark); }
    .radio-group label:has(input:checked) { border-color: var(--yolk-dark); background: var(--yolk-soft); color: var(--yolk-dark); }

    .form-actions {
        display: flex; justify-content: flex-end; gap: 10px;
        margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border);
    }

    @media (max-width: 700px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column-reverse; }
        .form-actions .btn { width: 100%; }
    }
</style>
@endpush
