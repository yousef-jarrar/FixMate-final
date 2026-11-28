export function reviewConfirmation(root) {
    let confirmed = false;
    let pending = false;
    root.addEventListener('submit', async event => {
        if (confirmed) { confirmed = false; return; }
        event.preventDefault();
        if (pending) return;
        pending = true;
        try {
            const result = window.Swal ? await window.Swal.fire({
                title: 'هل أنت متأكد؟',
                text: 'لن تتمكن من استرجاع هذا التقييم بعد حذفه.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
            }) : {isConfirmed: window.confirm('هل أنت متأكد من حذف هذا التقييم؟')};
            if (result.isConfirmed && root.isConnected) {
                confirmed = true;
                root.requestSubmit(event.submitter ?? undefined);
            }
        } finally {
            pending = false;
        }
    });
}
