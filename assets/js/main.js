/**
 * Main JavaScript file for Freelance Management System
 */

// DOM Content Loaded
document.addEventListener("DOMContentLoaded", () => {
  // Initialize all components
  initializeDropdowns()
  initializeModals()
  initializeFormValidation()
  initializeFileUploads()
  initializeNotifications()
})

// Dropdown functionality
function initializeDropdowns() {
  const dropdowns = document.querySelectorAll(".nav-dropdown")

  dropdowns.forEach((dropdown) => {
    const toggle = dropdown.querySelector(".dropdown-toggle")
    const menu = dropdown.querySelector(".dropdown-menu")

    if (toggle && menu) {
      // Close dropdown when clicking outside
      document.addEventListener("click", (e) => {
        if (!dropdown.contains(e.target)) {
          menu.style.opacity = "0"
          menu.style.visibility = "hidden"
          menu.style.transform = "translateY(-10px)"
        }
      })
    }
  })
}

// Modal functionality
function initializeModals() {
  const modalTriggers = document.querySelectorAll("[data-modal]")
  const modals = document.querySelectorAll(".modal")

  modalTriggers.forEach((trigger) => {
    trigger.addEventListener("click", function (e) {
      e.preventDefault()
      const modalId = this.getAttribute("data-modal")
      const modal = document.getElementById(modalId)
      if (modal) {
        showModal(modal)
      }
    })
  })

  modals.forEach((modal) => {
    const closeBtn = modal.querySelector(".modal-close")
    const overlay = modal.querySelector(".modal-overlay")

    if (closeBtn) {
      closeBtn.addEventListener("click", () => hideModal(modal))
    }

    if (overlay) {
      overlay.addEventListener("click", () => hideModal(modal))
    }
  })
}

function showModal(modal) {
  modal.style.display = "flex"
  document.body.style.overflow = "hidden"
  setTimeout(() => {
    modal.classList.add("active")
  }, 10)
}

function hideModal(modal) {
  modal.classList.remove("active")
  setTimeout(() => {
    modal.style.display = "none"
    document.body.style.overflow = ""
  }, 300)
}

// Form validation
function initializeFormValidation() {
  const forms = document.querySelectorAll("form[data-validate]")

  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!validateForm(this)) {
        e.preventDefault()
      }
    })

    // Real-time validation
    const inputs = form.querySelectorAll("input, textarea, select")
    inputs.forEach((input) => {
      input.addEventListener("blur", function () {
        validateField(this)
      })
    })
  })
}

function validateForm(form) {
  let isValid = true
  const inputs = form.querySelectorAll("input[required], textarea[required], select[required]")

  inputs.forEach((input) => {
    if (!validateField(input)) {
      isValid = false
    }
  })

  return isValid
}

function validateField(field) {
  const value = field.value.trim()
  const type = field.type
  let isValid = true
  let errorMessage = ""

  // Required field validation
  if (field.hasAttribute("required") && !value) {
    isValid = false
    errorMessage = "This field is required"
  }

  // Email validation
  if (type === "email" && value) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(value)) {
      isValid = false
      errorMessage = "Please enter a valid email address"
    }
  }

  // Password validation
  if (type === "password" && value) {
    if (value.length < 8) {
      isValid = false
      errorMessage = "Password must be at least 8 characters long"
    }
  }

  // Confirm password validation
  if (field.name === "confirm_password" && value) {
    const password = document.querySelector('input[name="password"]')
    if (password && value !== password.value) {
      isValid = false
      errorMessage = "Passwords do not match"
    }
  }

  // Display validation result
  showFieldValidation(field, isValid, errorMessage)

  return isValid
}

function showFieldValidation(field, isValid, errorMessage) {
  // Remove existing validation classes and messages
  field.classList.remove("error", "success")
  const existingError = field.parentNode.querySelector(".form-error")
  if (existingError) {
    existingError.remove()
  }

  if (!isValid) {
    field.classList.add("error")
    const errorDiv = document.createElement("div")
    errorDiv.className = "form-error"
    errorDiv.textContent = errorMessage
    field.parentNode.appendChild(errorDiv)
  } else if (field.value.trim()) {
    field.classList.add("success")
  }
}

// File upload functionality
function initializeFileUploads() {
  const fileInputs = document.querySelectorAll('input[type="file"]')

  fileInputs.forEach((input) => {
    input.addEventListener("change", function () {
      handleFileUpload(this)
    })
  })
}

function handleFileUpload(input) {
  const files = input.files
  const maxSize = 10 * 1024 * 1024 // 10MB
  const allowedTypes = [
    "image/jpeg",
    "image/png",
    "image/gif",
    "application/pdf",
    "application/msword",
    "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
  ]

  for (let i = 0; i < files.length; i++) {
    const file = files[i]

    // Check file size
    if (file.size > maxSize) {
      showNotification("File size must be less than 10MB", "error")
      input.value = ""
      return
    }

    // Check file type
    if (!allowedTypes.includes(file.type)) {
      showNotification("File type not allowed", "error")
      input.value = ""
      return
    }
  }

  // Show file preview if it's an image
  if (files.length > 0 && files[0].type.startsWith("image/")) {
    showImagePreview(input, files[0])
  }
}

function showImagePreview(input, file) {
  const reader = new FileReader()
  reader.onload = (e) => {
    let preview = input.parentNode.querySelector(".image-preview")
    if (!preview) {
      preview = document.createElement("div")
      preview.className = "image-preview"
      input.parentNode.appendChild(preview)
    }

    preview.innerHTML = `
            <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 0.5rem; margin-top: 0.5rem;">
            <button type="button" class="btn btn-sm btn-error" onclick="removeImagePreview(this)" style="margin-top: 0.5rem;">Remove</button>
        `
  }
  reader.readAsDataURL(file)
}

function removeImagePreview(button) {
  const preview = button.parentNode
  const input = preview.parentNode.querySelector('input[type="file"]')
  input.value = ""
  preview.remove()
}

// Notification system
function initializeNotifications() {
  // Auto-hide notifications after 5 seconds
  const notifications = document.querySelectorAll(".alert")
  notifications.forEach((notification) => {
    setTimeout(() => {
      hideNotification(notification)
    }, 5000)
  })
}

function showNotification(message, type = "info") {
  const notification = document.createElement("div")
  notification.className = `alert alert-${type}`
  notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" onclick="hideNotification(this.parentNode)">&times;</button>
    `

  // Add to page
  const container = document.querySelector(".main-content") || document.body
  container.insertBefore(notification, container.firstChild)

  // Auto-hide after 5 seconds
  setTimeout(() => {
    hideNotification(notification)
  }, 5000)
}

function hideNotification(notification) {
  notification.style.opacity = "0"
  notification.style.transform = "translateY(-20px)"
  setTimeout(() => {
    if (notification.parentNode) {
      notification.parentNode.removeChild(notification)
    }
  }, 300)
}

// AJAX helper functions
function makeRequest(url, method = "GET", data = null) {
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest()
    xhr.open(method, url)
    xhr.setRequestHeader("Content-Type", "application/json")

    xhr.onload = () => {
      if (xhr.status >= 200 && xhr.status < 300) {
        try {
          const response = JSON.parse(xhr.responseText)
          resolve(response)
        } catch (e) {
          resolve(xhr.responseText)
        }
      } else {
        reject(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`))
      }
    }

    xhr.onerror = () => {
      reject(new Error("Network error"))
    }

    if (data) {
      xhr.send(JSON.stringify(data))
    } else {
      xhr.send()
    }
  })
}

// Utility functions
function formatCurrency(amount) {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  }).format(amount)
}

function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  })
}

function timeAgo(dateString) {
  const date = new Date(dateString)
  const now = new Date()
  const diffInSeconds = Math.floor((now - date) / 1000)

  if (diffInSeconds < 60) return "just now"
  if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + " minutes ago"
  if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + " hours ago"
  if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + " days ago"
  if (diffInSeconds < 31536000) return Math.floor(diffInSeconds / 2592000) + " months ago"
  return Math.floor(diffInSeconds / 31536000) + " years ago"
}

// Export functions for use in other scripts
window.FreelanceHub = {
  showModal,
  hideModal,
  showNotification,
  hideNotification,
  makeRequest,
  formatCurrency,
  formatDate,
  timeAgo,
}
