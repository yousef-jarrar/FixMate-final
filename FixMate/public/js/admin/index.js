import { initializeOverviewActivity } from "./dashboard.js";
import { categoryList } from "./categories.js";
import { categoryForm } from "./category-form.js";
import { vendorRequestActions } from "./service-requests.js";
import { serviceActions } from "./services.js";
import { userActions } from "./users.js";
import { refundActions } from "./refunds.js";
import { reviewConfirmation } from "./reviews.js";

function dashboardActions(dialog) {
    const events = new AbortController();
    initializeOverviewActivity(dialog, events.signal);
    document.addEventListener("turbo:before-cache", () => {
        events.abort();
        initialized.delete(dialog);
    }, { once: true });
}

const actions = [
    ["[data-overview-activity]", dashboardActions],
    ["#category-dashboard", categoryList],
    ["[data-category-api-form]", categoryForm],
    ["#statusUserForm", userActions],
    [".refunds-page", refundActions],
    ["#request-decision-form", vendorRequestActions],
    ["#admin-services", serviceActions],
    ["[data-confirm-review-delete]", reviewConfirmation],
];

const initialized = new WeakSet();

function initializePageActions() {
    for (const [selector, initialize] of actions) {
        for (const element of document.querySelectorAll(selector)) {
            if (initialized.has(element)) continue;
            initialize(element);
            initialized.add(element);
        }
    }
}

initializePageActions();
document.addEventListener("turbo:load", initializePageActions);
