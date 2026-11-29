import Swal from 'sweetalert2'

const brand = () => {
    const value = getComputedStyle(document.documentElement).getPropertyValue('--brand-600').trim()
    return value ? `rgb(${value.split(' ').join(',')})` : '#0D9488'
}

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2800,
    timerProgressBar: true,
    customClass: { popup: 'jt-toast' },
    didOpen: (el) => {
        el.addEventListener('mouseenter', Swal.stopTimer)
        el.addEventListener('mouseleave', Swal.resumeTimer)
    },
})

export function toastSuccess(message = 'Saved successfully.') {
    return toast.fire({ icon: 'success', title: message, iconColor: brand() })
}

export function toastError(message = 'Something went wrong.') {
    return toast.fire({ icon: 'error', title: message })
}

/** Resolves true when the user confirms. Use before every destructive action. */
export async function confirmDelete({ title = 'Delete this item?', text = "This action can't be undone.", confirmButtonText = 'Yes, delete it', cancelButtonText = 'Cancel' } = {}) {
    const result = await Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        reverseButtons: true,
        focusCancel: true,
        buttonsStyling: false,
        customClass: { confirmButton: 'btn-danger mx-1', cancelButton: 'btn-secondary mx-1', popup: 'jt-dialog' },
    })
    return result.isConfirmed
}

/** First Laravel validation message (or the response message). */
export function firstApiError(error, fallback = 'Something went wrong.') {
    const errors = error?.response?.data?.errors
    if (errors) {
        const key = Object.keys(errors)[0]
        if (key) return Array.isArray(errors[key]) ? errors[key][0] : String(errors[key])
    }
    if (error?.response?.status === 413) return error?.response?.data?.message || 'The file is too large for the server.'
    return error?.response?.data?.message || fallback
}

export default Swal
