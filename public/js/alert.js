const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    customClass: {
        popup: "rounded-lg shadow-lg px-6 py-2",
    },
});

const swal2colors = {
    success: "#16a34a", // green-600
    error: "#dc2626", // red-600
    info: "#2563eb", // blue-600
    warning: "#ca8a04", // yellow-600
};

// Wrapper: Toast Notification
function showToast(options = {}) {
    const { type = "success", text = null, title = "Berhasil!" } = options;
    Toast.fire({
        icon: type,
        title: title,
        text: text,
        background: "#fff",
        color: "#374151", // gray-700
        iconColor: swal2colors[type] || "#16a34a",
    });
}

// Wrapper: Alert dialog
function showAlert(options = {}) {
    const { title = "Info", text = "", type = "info" } = options;
    return Swal.fire({
        title: title,
        text: text,
        icon: type,
        confirmButtonColor: "#16a34a", // green
        cancelButtonColor: "#dc2626", // red
        background: "#fff",
        color: "#374151",
    });
}

// Wrapper: Prompt
function showPrompt(options = {}) {
    const {
        confirmText,
        cancelText,
        title = "Yakin?",
        text = "Apakah anda yakin?",
    } = options;
    return Swal.fire({
        title,
        text,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#16a34a",
        confirmButtonText: "Iya" || confirmText,
        cancelButtonColor: "#dc2626",
        cancelButtonText: "Batal" || cancelText,
        background: "#fff",
        color: "#374151",
    });
}
