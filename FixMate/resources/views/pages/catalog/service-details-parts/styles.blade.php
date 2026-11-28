<style>
    .service-details-page {
        --sd-green: #176b5b;
        --sd-green-dark: #105346;
        --sd-ink: #18342e;
        --sd-muted: #71817c;
        --sd-line: #e4ece8;
        direction: inherit;
        min-height: 70vh;
        padding: 28px 0 64px;
        color: var(--sd-ink);
        background: #f8faf9;
    }

    .service-details-page *,
    .service-details-page *::before,
    .service-details-page *::after {
        box-sizing: border-box;
    }

    .sd-container {
        width: min(1120px, calc(100% - 32px));
        margin-inline: auto;
    }

    .sd-breadcrumb {
        margin: 0 0 18px;
        color: var(--sd-muted);
        font-size: 14px;
    }

    .sd-breadcrumb a {
        color: var(--sd-green);
        text-decoration: none;
    }

    .sd-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(290px, .8fr);
        gap: 22px;
        align-items: start;
    }

    .sd-main,
    .sd-aside {
        display: grid;
        gap: 18px;
    }

    .sd-card {
        overflow: hidden;
        border: 1px solid var(--sd-line);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 8px 25px #18342e08;
    }


    .sd-cover {
        display: block;
        width: 100%;
        height: 340px;
        background-color: #e4eee9;
        object-fit: cover;
    }

    .sd-card-content,
    .sd-aside-card {
        padding: 23px;
    }

    .sd-category {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 999px;
        color: var(--sd-green);
        background: #eaf4ef;
        font-size: 13px;
        font-weight: 700;
    }

    .sd-title {
        margin: 13px 0 9px;
        font-size: clamp(25px, 3vw, 35px);
        line-height: 1.35;
    }

    .sd-description {
        margin: 0;
        color: var(--sd-muted);
        line-height: 1.9;
        white-space: pre-line;
    }

    .sd-price-label {
        margin: 0 0 3px;
        color: var(--sd-muted);
        font-size: 14px;
    }

    .sd-price {
        margin: 0 0 17px;
        color: var(--sd-green);
        font-size: 30px;
        font-weight: 800;
    }

    .sd-button {
        display: block;
        width: 100%;
        padding: 12px 15px;
        border: 0;
        border-radius: 10px;
        color: #fff;
        background: var(--sd-green);
        text-align: center;
        text-decoration: none;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s ease;
    }

    .sd-button:hover {
        color: #fff;
        background: var(--sd-green-dark);
    }

    .sd-button-outline {
        margin-top: 10px;
        border: 1px solid var(--sd-line);
        color: var(--sd-green);
        background: #fff;
    }

    .sd-button-outline:hover {
        color: var(--sd-green-dark);
        background: #f4f8f6;
    }

    .sd-heading {
        margin: 0 0 15px;
        font-size: 19px;
    }

    .sd-vendor {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sd-avatar {
        display: grid;
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        place-items: center;
        overflow: hidden;
        border-radius: 50%;
        color: var(--sd-green);
        background: #e8f3ee;
        object-fit: cover;
        font-size: 20px;
        font-weight: 700;
    }

    .sd-vendor-name {
        margin: 0 0 4px;
        font-weight: 800;
    }

    .sd-muted {
        color: var(--sd-muted);
        font-size: 14px;
    }

    .sd-rating {
        margin: 14px 0;
        color: var(--sd-muted);
        font-size: 14px;
    }

    .sd-stars {
        color: #a8790c;
        font-weight: 800;
        white-space: nowrap;
    }

    .sd-booking-intro {
        margin: -4px 0 16px;
        color: var(--sd-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .sd-booking-section,
    .sd-reviews {
        margin-block-start: 18px;
    }

    .sd-booking-section { scroll-margin-top: calc(var(--topbar-h, 73px) + 1rem); }
    .sd-booking-form { display: grid; gap: 1.25rem; align-items: start; }
    .sd-booking-form:has(.sd-booking-fields) {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }
    .sd-booking-calendar {
        min-width: 0;
        padding: .9rem;
        border: 1px solid var(--sd-line);
        border-radius: .6rem;
    }
    .sd-booking-form:not(:has(.sd-booking-fields)) .sd-booking-calendar { width: min(100%, 31rem); }
    .sd-booking-calendar .fixmate-calendar-grid { margin-block-end: 0; }
    .sd-booking-fields .visit-location { margin-block-start: 0; }
    .sd-booking-fields :is([data-slot-time-help], [data-visit-status]) { margin-block: .35rem 0; }
    .sd-booking-fields [data-visit-status]:empty { display: none; }
    .sd-booking-empty { margin: 0; }
    .sd-booking-fields .sd-booking-submit { margin: .25rem 0 0; }

    .sd-day {
        margin: 18px 0 9px;
        font-size: 15px;
        font-weight: 800;
    }

    .sd-slots {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .sd-slot {
        position: relative;
        display: block;
        cursor: pointer;
    }

    .sd-slot input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .sd-slot span {
        display: block;
        padding: 11px 8px;
        border: 1px solid var(--sd-line);
        border-radius: 9px;
        background: #fff;
        text-align: center;
        direction: ltr;
        font-weight: 700;
        transition: .15s ease;
    }

    .sd-slot input:checked + span {
        border-color: var(--sd-green);
        color: var(--sd-green);
        background: #edf6f1;
        box-shadow: 0 0 0 2px #176b5b18;
    }

    .sd-slot input:focus-visible + span {
        outline: 3px solid #176b5b55;
    }

    .sd-error {
        margin: 0 0 14px;
        padding: 11px 13px;
        border: 1px solid #f0caca;
        border-radius: 9px;
        color: #8b2929;
        background: #fff2f2;
    }

    .sd-review {
        padding: 14px 0;
        border-top: 1px solid var(--sd-line);
    }

    .sd-review:first-of-type {
        border-top: 0;
    }

    .sd-review-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .sd-review-comment {
        margin: 8px 0 0;
        color: var(--sd-muted);
        line-height: 1.7;
    }

    .sd-review-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
        font-size: 14px;
    }

    .sd-review-pagination a,
    .sd-review-pagination span {
        padding: 8px 12px;
        border: 1px solid var(--sd-line);
        border-radius: 8px;
        color: var(--sd-green);
        background: #fff;
        text-decoration: none;
    }

    .sd-review-pagination .sd-page-disabled {
        color: var(--sd-muted);
        background: #f6f8f7;
    }

    @media (max-width: 800px) {
        .sd-layout,
        .sd-booking-form:has(.sd-booking-fields) {
            grid-template-columns: 1fr;
        }

        .sd-cover {
            height: 270px;
        }
    }

    @media (max-width: 520px) {
        .sd-container {
            width: min(100% - 24px, 1120px);
        }

        .sd-cover {
            height: 220px;
        }

        .sd-card-content,
        .sd-aside-card {
            padding: 17px;
        }
    }
</style>
