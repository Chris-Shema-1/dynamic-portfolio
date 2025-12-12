// Main JavaScript for Portfolio Frontend

document.addEventListener("DOMContentLoaded", () => {
  // ===== Theme Toggle =====
  const themeToggle = document.getElementById("themeToggle")
  const htmlElement = document.documentElement

  // Initialize theme from localStorage or system preference
  const initializeTheme = () => {
    const savedTheme = localStorage.getItem("portfolioTheme")
    const isDarkMode = savedTheme === "dark" || 
                       (!savedTheme && window.matchMedia("(prefers-color-scheme: dark)").matches)
    
    if (isDarkMode) {
      htmlElement.classList.add("dark-theme")
      if (themeToggle) {
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>'
        themeToggle.setAttribute("aria-label", "Switch to light theme")
      }
      localStorage.setItem("portfolioTheme", "dark")
    } else {
      htmlElement.classList.remove("dark-theme")
      if (themeToggle) {
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>'
        themeToggle.setAttribute("aria-label", "Switch to dark theme")
      }
      localStorage.setItem("portfolioTheme", "light")
    }
  }

  // Initialize theme on page load
  initializeTheme()

  // Theme toggle button click handler
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      htmlElement.classList.toggle("dark-theme")
      
      const isDark = htmlElement.classList.contains("dark-theme")
      
      // Update button icon
      if (isDark) {
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>'
        themeToggle.setAttribute("aria-label", "Switch to light theme")
        localStorage.setItem("portfolioTheme", "dark")
      } else {
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>'
        themeToggle.setAttribute("aria-label", "Switch to dark theme")
        localStorage.setItem("portfolioTheme", "light")
      }
    })
  }

  // Mobile Navigation Toggle
  const navToggle = document.getElementById("navToggle")
  const navMenu = document.getElementById("navMenu")

  if (navToggle) {
    navToggle.addEventListener("click", () => {
      navMenu.classList.toggle("active")
    })
  }

  // Smooth Scroll for Navigation Links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault()
      const target = document.querySelector(this.getAttribute("href"))
      if (target) {
        target.scrollIntoView({ behavior: "smooth" })
      }
    })
  })

  // Testimonials Carousel
  let currentSlide = 0
  const slides = document.querySelectorAll(".testimonial-slide")
  const prevBtn = document.getElementById("prevBtn")
  const nextBtn = document.getElementById("nextBtn")

  function showSlide(index) {
    slides.forEach((slide) => slide.classList.remove("active"))
    if (slides[index]) {
      slides[index].classList.add("active")
    }
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      currentSlide = currentSlide > 0 ? currentSlide - 1 : slides.length - 1
      showSlide(currentSlide)
    })
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      currentSlide = currentSlide < slides.length - 1 ? currentSlide + 1 : 0
      showSlide(currentSlide)
    })
  }

  // Auto-rotate carousel
  if (slides.length > 1) {
    setInterval(() => {
      currentSlide = currentSlide < slides.length - 1 ? currentSlide + 1 : 0
      showSlide(currentSlide)
    }, 5000)
  }

  // Contact Form AJAX Submission
  const contactForm = document.getElementById("contactForm")

  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault()

      const submitBtn = document.getElementById("submitBtn")
      const btnText = document.getElementById("btnText")
      const btnLoader = document.getElementById("btnLoader")
      const successMessage = document.getElementById("successMessage")
      const errorMessage = document.getElementById("errorMessage")

      // Clear previous messages
      successMessage.style.display = "none"
      errorMessage.style.display = "none"

      // Show loading state
      submitBtn.disabled = true
      btnText.style.display = "none"
      btnLoader.style.display = "inline-flex"

      // Get form data
      const formData = new FormData(contactForm)

      // Send AJAX request
      fetch("../api/add_message.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          submitBtn.disabled = false
          btnText.style.display = "inline"
          btnLoader.style.display = "none"

          if (data.success) {
            successMessage.style.display = "block"
            contactForm.reset()

            // Auto-hide success message after 5 seconds
            setTimeout(() => {
              successMessage.style.display = "none"
            }, 5000)
          } else {
            errorMessage.style.display = "block"
            document.getElementById("errorText").textContent = data.error || "An error occurred"
          }
        })
        .catch((error) => {
          console.error("[v0] Error:", error)
          submitBtn.disabled = false
          btnText.style.display = "inline"
          btnLoader.style.display = "none"
          errorMessage.style.display = "block"
          document.getElementById("errorText").textContent = "Network error. Please try again."
        })
    })
  }

  // Fade-in Animation on Scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1"
        entry.target.style.transform = "translateY(0)"
      }
    })
  }, observerOptions)

  document.querySelectorAll(".skill-item, .service-card, .project-card").forEach((el) => {
    el.style.opacity = "0"
    el.style.transform = "translateY(20px)"
    el.style.transition = "all 0.5s ease"
    observer.observe(el)
  })
})
