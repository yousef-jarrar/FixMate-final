<style>
    #admin-service-requests {
        padding-bottom: 60px;
    }

    #admin-service-requests .requests-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 12px;
        margin-bottom: 24px;
    }

    #admin-service-requests .filter-field {
        flex: 1 1 180px;
    }

    #admin-service-requests .filter-search {
        flex: 2 1 260px;
    }

    #admin-service-requests .filter-field label {
        display: block;
        margin-bottom: 7px;
        font-weight: 700;
    }

    #admin-service-requests .filter-field input,
    #admin-service-requests .filter-field select {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: var(--surface);
    }

    #admin-service-requests .filter-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    #admin-service-requests .request-reason {
        padding: 12px;
        border-radius: 9px;
        background: #fef2f2;
        color: #991b1b;
    }

    .request-modal-backdrop[hidden] {
        display: none !important;
    }

    .request-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 2000;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        background: rgba(0, 0, 0, .55);
    }

    .request-modal {
        width: min(100%, 480px);
        max-height: 90vh;
        overflow-y: auto;
        background: var(--surface);
        border-radius: 16px;
        padding: 24px;
        direction: inherit;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
    }

    .request-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .request-modal-header h2 {
        font-size: 21px;
        margin: 0;
    }

    .request-modal-close {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 8px;
        background: var(--admin-hover);
        font-size: 24px;
    }

    .request-modal label {
        display: block;
        margin: 18px 0 8px;
        font-weight: 700;
    }

    .request-modal textarea {
        width: 100%;
        min-height: 110px;
        resize: vertical;
        padding: 12px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
    }

    .request-modal-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    @media (max-width: 650px) {
        #admin-service-requests .requests-filters {
            flex-direction: column;
            align-items: stretch;
        }

        #admin-service-requests .filter-field,
        #admin-service-requests .filter-search {
            flex: auto;
        }

        #admin-service-requests .filter-actions .btn {
            flex: 1;
        }

        .request-modal {
            padding: 18px;
        }
    }
</style>
