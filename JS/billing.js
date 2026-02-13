let subtotal = 0;

function generateInvoiceId() {
  const id = "INV-" + Math.floor(Math.random() * 1000000);
  document.getElementById("invoiceId").textContent = id;
}

function setInvoiceDate() {
  const now = new Date();
  const formatted = now.toLocaleString("en-IN", {
    dateStyle: "medium",
    timeStyle: "short"
  });
  document.getElementById("invoiceDate").textContent = formatted;
}

function addItem() {
  const item = document.getElementById("item").value;
  const quantity = parseInt(document.getElementById("quantity").value);
  const unitPrice = parseFloat(document.getElementById("unitPrice").value);

  if (!item || isNaN(quantity) || isNaN(unitPrice)) {
    alert("Please enter valid item, quantity, and unit price.");
    return;
  }

  const lineTotal = quantity * unitPrice;
  const tableBody = document.querySelector("#billingTable tbody");
  const newRow = document.createElement("tr");
  newRow.innerHTML = `
    <td>${item}</td>
    <td>${quantity}</td>
    <td>₹${unitPrice.toFixed(2)}</td>
    <td>₹${lineTotal.toFixed(2)}</td>
  `;
  tableBody.appendChild(newRow);

  subtotal += lineTotal;
  const tax = subtotal * 0.18;
  const grandTotal = subtotal + tax;

  document.getElementById("subtotal").textContent = `₹${subtotal.toFixed(2)}`;
  document.getElementById("tax").textContent = `₹${tax.toFixed(2)}`;
  document.getElementById("grandTotal").textContent = `₹${grandTotal.toFixed(2)}`;

  document.getElementById("item").value = "";
  document.getElementById("quantity").value = "";
  document.getElementById("unitPrice").value = "";
}

function printInvoice() {
  const name = document.getElementById("customerName").value;
  const contact = document.getElementById("customerContact").value;
  const mobile = document.getElementById("customerMobile").value;
  const address = document.getElementById("customerAddress").value;
  const paymentMethod = document.getElementById("paymentMethod").value;

  if (!name || !contact || !mobile || !address || !paymentMethod) {
    alert("Please fill in all customer details and select a payment method before printing.");
    return;
  }

  window.print();
}

window.onload = () => {
  generateInvoiceId();
  setInvoiceDate();
};
