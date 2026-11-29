import Swal from "sweetalert2";

const brand = "#2f7332";

const toastMixin = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2800,
    timerProgressBar: true,
    didOpen: (el) => {
        el.addEventListener("mouseenter", Swal.stopTimer);
        el.addEventListener("mouseleave", Swal.resumeTimer);
    },
});

export function toastSuccess(message = "Saved successfully.") {
    return toastMixin.fire({ icon: "success", title: message, iconColor: brand });
}

export function toastError(message = "Something went wrong.") {
    return toastMixin.fire({ icon: "error", title: message });
}

/**
 * Resolves true if the user confirmed, false otherwise.
 * Use before any destructive action (delete, unpublish, etc).
 */
export async function confirmDelete({
    title = "Delete this item?",
    text = "This action can't be undone.",
    confirmButtonText = "Yes, delete it",
} = {}) {
    const result = await Swal.fire({
        title,
        text,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText: "Cancel",
        confirmButtonColor: "#dc2626",
        cancelButtonColor: "#6b7280",
        reverseButtons: true,
        focusCancel: true,
    });
    return result.isConfirmed;
}

/** Pulls the first validation message out of a Laravel 422 error bag, for a friendlier toast. */
export function firstApiError(error, fallback = "Something went wrong.") {
    const errors = error?.response?.data?.errors;
    if (errors) {
        const firstKey = Object.keys(errors)[0];
        if (firstKey) return errors[firstKey][0];
    }
    return error?.response?.data?.message || fallback;
}

export default Swal;
