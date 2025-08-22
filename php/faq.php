<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ | AgroTrust</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f9fafb;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .faq-container {
      max-width: 800px;
      margin: 50px auto;
      padding: 20px;
    }

    .faq-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .faq-header h1 {
      font-size: 2rem;
      color: #16a34a;
    }

    .faq-item {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      margin-bottom: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .faq-question {
      padding: 15px 20px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq-question:hover {
      background: #f3f4f6;
    }

    .faq-question i {
      transition: transform 0.3s ease;
    }

    .faq-answer {
      max-height: 0;
      overflow: hidden;
      padding: 0 20px;
      font-size: 1rem;
      line-height: 1.5;
      background: #fafafa;
      transition: max-height 0.4s ease, padding 0.3s ease;
    }

    .faq-item.active .faq-answer {
      max-height: 200px;
      padding: 15px 20px;
    }

    .faq-item.active .faq-question i {
      transform: rotate(180deg);
    }

    /* Question Form */
    .question-form {
      margin-top: 40px;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      border: 1px solid #e5e7eb;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .question-form h2 {
      margin-bottom: 15px;
      color: #16a34a;
      font-size: 1.3rem;
    }

    .question-form input,
    .question-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    .question-form button {
      background: #16a34a;
      color: #fff;
      border: none;
      padding: 12px 20px;
      font-size: 1rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .question-form button:hover {
      background: #15803d;
    }

    .success-message {
      display: none;
      margin-top: 10px;
      color: #16a34a;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="faq-container">
    <div class="faq-header">
      <h1>Frequently Asked Questions</h1>
      <p>Find answers to common questions about AgroTrust</p>
    </div>

    <!-- FAQ Items -->
    <div class="faq-item">
      <div class="faq-question">
        <span>What is AgroTrust?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        AgroTrust is a platform that provides digital certification and token-based payments for agriculture and livestock-related services.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>How can I add funds to my wallet?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        You can add funds by purchasing AGT tokens or depositing BDT using bKash, Nagad, or bank transfer from the Add Funds page in your dashboard.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Is my payment secure?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        Yes. AgroTrust uses encrypted payment gateways and ensures compliance with industry-standard security practices.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Can I withdraw my AGT tokens back to BDT?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        Yes. You can convert AGT tokens back into BDT through supported withdrawal methods inside your wallet dashboard.
      </div>
    </div>

    <!-- Ask Question Form -->
    <div class="question-form">
      <h2>Have a Question?</h2>
      <form id="faqForm">
        <input type="text" id="name" placeholder="Your Name" required>
        <input type="email" id="email" placeholder="Your Email" required>
        <textarea id="question" rows="4" placeholder="Type your question here..." required></textarea>
        <button type="submit">Submit Question</button>
        <p class="success-message" id="successMessage">✅ Thank you! Your question has been submitted.</p>
      </form>
    </div>
  </div>

  <script>
    // FAQ toggle
    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {
      item.querySelector(".faq-question").addEventListener("click", () => {
        item.classList.toggle("active");

        // Close others when one is opened
        faqItems.forEach(other => {
          if (other !== item) {
            other.classList.remove("active");
          }
        });
      });
    });

    // Handle form submission
    document.getElementById("faqForm").addEventListener("submit", function(e) {
      e.preventDefault();
      document.getElementById("successMessage").style.display = "block";
      this.reset();
    });
  </script>
</body>
</html>
