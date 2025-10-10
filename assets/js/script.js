// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  });
});
//form validation
const forms = document.querySelectorAll("form");
forms.forEach((form) => {
  form.addEventListener("submit", function (e) {
    const requiredFields = form.querySelectorAll("[required]");
    let isValid = true;

    requiredFields.forEach((field) => {
      if (!field.value.trim()) {
        isValid = false;
        field.style.borderColor = "#dc3545";
      } else {
        field.style.borderColor = "#ddd";
      }
    });

    if (!isValid) {
      e.preventDefault();
      alert("Please fill in all required fields");
    }
  });
});
//image preview
const imageInputs = document.querySelectorAll('input[type="file"]');
imageInputs.forEach((input) => {
  input.addEventListener("change", function (e) {
    const file = e.target.files[0];
    if (file && file.type.startsWith("image/")) {
      const reader = new FileReader();
      reader.onload = function (e) {
        // Create preview if doesn't exist
        let preview = document.getElementById("image-preview");
        if (!preview) {
          preview = document.createElement("img");
          preview.id = "image-preview";
          preview.style.maxWidth = "200px";
          preview.style.marginTop = "10px";
          input.parentNode.appendChild(preview);
        }
        preview.src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  });
});

// alert before delete
const deleteLinks = document.querySelectorAll('a[href*="delete"]');
deleteLinks.forEach((link) => {
  link.addEventListener("click", function (e) {
    if (!link.hasAttribute("onclick")) {
      if (!confirm("Are you sure you want to delete this item?")) {
        e.preventDefault();
      }
    }
  });
});

// hide alerts after 5 seconds
const alerts = document.querySelectorAll(".alert");
alerts.forEach((alert) => {
  setTimeout(() => {
    alert.style.transition = "opacity 0.5s";
    alert.style.opacity = "0";
    setTimeout(() => alert.remove(), 500);
  }, 5000);
});

//count characters
const textareas = document.querySelectorAll("textarea");
textareas.forEach((textarea) => {
  const counter = document.createElement("div");
  counter.style.cssText =
    "text-align: right; color: #666; font-size: 0.9rem; margin-top: 0.25rem;";
  textarea.parentNode.appendChild(counter);

  const updateCounter = () => {
    const length = textarea.value.length;
    counter.textContent = `${length} characters`;
  };

  textarea.addEventListener("input", updateCounter);
  updateCounter();
});

console.log("MindCanvas Blog System loaded successfully!");
