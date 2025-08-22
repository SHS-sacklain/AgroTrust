// Option switching between AGT tokens and BDT
const optionCards = document.querySelectorAll(".option-card");
const tokenForm = document.getElementById("tokenForm");
const bdtForm = document.getElementById("bdtForm");

optionCards.forEach(card => {
  card.addEventListener("click", () => {
    optionCards.forEach(c => c.classList.remove("active"));
    card.classList.add("active");

    if (card.dataset.option === "token") {
      tokenForm.style.display = "block";
      bdtForm.style.display = "none";
    } else {
      tokenForm.style.display = "none";
      bdtForm.style.display = "block";
    }
  });
});

// Payment method selection
const paymentMethods = document.querySelectorAll(".payment-method");
paymentMethods.forEach(method => {
  method.addEventListener("click", () => {
    paymentMethods.forEach(m => m.classList.remove("active"));
    method.classList.add("active");
  });
});

// Live conversion AGT → BDT
const agtInput = document.getElementById("agtAmount");
const bdtEquivalent = document.getElementById("bdtEquivalent");
const conversionRate = 150; // 1 AGT = 150 BDT

agtInput.addEventListener("input", () => {
  let agtValue = parseInt(agtInput.value) || 0;
  bdtEquivalent.textContent = `৳${(agtValue * conversionRate).toLocaleString()}`;
});

// Modal handling
const modal = document.getElementById("paymentModal");
const proceedBtn = document.getElementById("proceedPayment");
const modalClose = document.querySelector(".modal-close");
const paymentContent = document.getElementById("paymentContent");

proceedBtn.addEventListener("click", () => {
  modal.style.display = "flex";
  const activeMethod = document.querySelector(".payment-method.active")?.dataset.method;

  if (activeMethod === "bkash") {
    paymentContent.innerHTML = `<p>Send money via <strong>bKash</strong> to 01XXXXXXXXX.</p>`;
  } else if (activeMethod === "nagad") {
    paymentContent.innerHTML = `<p>Pay with <strong>Nagad</strong> to 01XXXXXXXXX.</p>`;
  } else {
    paymentContent.innerHTML = `<p>Use <strong>Bank Transfer</strong> to account 123-456-789.</p>`;
  }
});

modalClose.addEventListener("click", () => {
  modal.style.display = "none";
});

window.addEventListener("click", e => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});
