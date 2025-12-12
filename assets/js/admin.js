// Admin Dashboard JavaScript

document.addEventListener("DOMContentLoaded", () => {
  // Sidebar Toggle
  const sidebarToggle = document.getElementById("sidebarToggle")
  const sidebar = document.getElementById("sidebar")

  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed")
      localStorage.setItem("sidebarCollapsed", sidebar.classList.contains("collapsed"))
    })

    // Restore sidebar state from localStorage
    if (localStorage.getItem("sidebarCollapsed") === "true") {
      sidebar.classList.add("collapsed")
    }
  }

  // Image Preview for File Uploads
  const fileInputs = document.querySelectorAll('input[type="file"]')

  fileInputs.forEach((input) => {
    input.addEventListener("change", (e) => {
      const file = e.target.files[0]
      const previewContainer = document.getElementById("imagePreview")
      const previewImg = document.getElementById("previewImg")

      if (file && file.type.startsWith("image/") && previewContainer && previewImg) {
        const reader = new FileReader()

        reader.onload = (e) => {
          previewImg.src = e.target.result
          previewContainer.style.display = "block"
        }

        reader.readAsDataURL(file)
      }
    })
  })

  // Auto-hide alerts after 5 seconds
  const alerts = document.querySelectorAll(".alert")
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0"
      setTimeout(() => {
        alert.style.display = "none"
      }, 300)
    }, 5000)
  })

  // Set active nav item based on current page
  const currentPage = window.location.pathname.split("/").pop()
  document.querySelectorAll(".nav-item").forEach((item) => {
    if (item.getAttribute("href") === currentPage) {
      item.classList.add("active")
    }
  })

  // Modal close on outside click
  document.querySelectorAll(".modal").forEach((modal) => {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        modal.classList.remove("active")
      }
    })
  })
})

// Toast Notification Function
function showToast(message, type = "success") {
  const toast = document.createElement("div")
  toast.className = `alert alert-${type}`
  toast.style.position = "fixed"
  toast.style.top = "20px"
  toast.style.right = "20px"
  toast.style.zIndex = "10000"
  toast.style.minWidth = "300px"
  toast.textContent = message

  document.body.appendChild(toast)

  setTimeout(() => {
    toast.style.opacity = "0"
    setTimeout(() => toast.remove(), 300)
  }, 3000)
}
