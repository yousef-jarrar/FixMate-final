<style>
body[data-page="vendor-availability"] .availability-create-fields {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}
body[data-page="vendor-availability"] .availability-create-form .field {
    min-width: 0;
    margin-bottom: 12px;
}
body[data-page="vendor-availability"] .availability-days {
    display: grid;
    gap: 20px;
}
body[data-page="vendor-availability"] .availability-day-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 0 0 9px;
}
body[data-page="vendor-availability"] .availability-day-heading h3 {
    margin: 0;
    font-size: 16px;
}
body[data-page="vendor-availability"] .availability-period-count {
    color: var(--muted);
    font-size: 12px;
}
body[data-page="vendor-availability"] .availability-periods {
    display: grid;
    gap: 9px;
}
body[data-page="vendor-availability"] .availability-card {
    overflow: hidden;
    border: 1px solid var(--line);
    border-radius: 11px;
    background: var(--surface);
}
body[data-page="vendor-availability"] .availability-card[open] {
    border-color: #dfcf8b;
    box-shadow: 0 4px 14px #2021240a;
}
body[data-page="vendor-availability"] .availability-summary {
    display: grid;
    grid-template-columns: minmax(120px, 1fr) auto auto;
    align-items: center;
    gap: 16px;
    min-height: 62px;
    padding: 10px 15px;
    cursor: pointer;
    list-style: none;
}
body[data-page="vendor-availability"] .availability-summary::-webkit-details-marker {
    display: none;
}
body[data-page="vendor-availability"] .availability-time {
    font-size: 17px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    direction: ltr;
    text-align: right;
    white-space: nowrap;
}
body[data-page="vendor-availability"] .availability-summary-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--muted);
    font-size: 12px;
    white-space: nowrap;
}
body[data-page="vendor-availability"] .availability-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--success);
    font-weight: 700;
}
body[data-page="vendor-availability"] .availability-status::before {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2c9b65;
    content: "";
}
body[data-page="vendor-availability"] .availability-status.is-inactive {
    color: var(--muted);
}
body[data-page="vendor-availability"] .availability-status.is-inactive::before {
    background: #a6adb3;
}
body[data-page="vendor-availability"] .availability-edit-label {
    color: var(--warn);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}
body[data-page="vendor-availability"] .availability-edit-label::after {
    display: inline-block;
    margin-inline-start: 7px;
    content: "⌄";
    transition: transform .15s ease;
}
body[data-page="vendor-availability"] .availability-card[open] .availability-edit-label::after {
    transform: rotate(180deg);
}
body[data-page="vendor-availability"] .availability-editor {
    padding: 14px 15px 15px;
    border-top: 1px solid var(--line);
    background: var(--admin-field);
}
body[data-page="vendor-availability"] .availability-form {
    display: grid;
    grid-template-columns: minmax(120px, 1.1fr) repeat(2, minmax(94px, .8fr)) auto;
    align-items: end;
    gap: 10px;
    min-width: 0;
}
body[data-page="vendor-availability"] .availability-form .form-row {
    display: contents;
}
body[data-page="vendor-availability"] .availability-form .field {
    min-width: 0;
    margin: 0;
}
body[data-page="vendor-availability"] .availability-form .field label {
    white-space: nowrap;
}
body[data-page="vendor-availability"] .availability-form .field input,
body[data-page="vendor-availability"] .availability-form .field select {
    min-height: 42px;
    padding: 8px 10px;
}
body[data-page="vendor-availability"] .availability-active {
    display: flex;
    align-items: center;
    gap: 7px;
    min-height: 42px;
    white-space: nowrap;
    font-size: 13px;
    font-weight: 700;
}
body[data-page="vendor-availability"] .availability-active input {
    width: 18px;
    height: 18px;
    margin: 0;
    accent-color: #b28d00;
}
body[data-page="vendor-availability"] .availability-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 12px;
}
body[data-page="vendor-availability"] .availability-disable-form {
    display: flex;
}
body[data-page="vendor-availability"] .availability-actions .btn {
    min-height: 40px;
}
@media (max-width: 900px) {
    body[data-page="vendor-availability"] .availability-summary {
        grid-template-columns: minmax(100px, 1fr) auto auto;
        gap: 10px;
    }
}
@media (max-width: 650px) {
    body[data-page="vendor-availability"] .availability-create-fields,
    body[data-page="vendor-availability"] .availability-form {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    body[data-page="vendor-availability"] .availability-active {
        grid-column: 1 / -1;
    }
    body[data-page="vendor-availability"] .availability-summary {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 7px 10px;
        padding: 11px 12px;
    }
    body[data-page="vendor-availability"] .availability-summary-meta {
        grid-column: 1;
        grid-row: 2;
        flex-wrap: wrap;
    }
    body[data-page="vendor-availability"] .availability-edit-label {
        grid-column: 2;
        grid-row: 1 / 3;
    }
    body[data-page="vendor-availability"] .availability-actions {
        flex-wrap: wrap;
        justify-content: flex-start;
    }
}
</style>
