function toggleDonation() {
  const type = document.getElementById("donation_type").value;
  const money = document.getElementById("moneyBox");
  const item = document.getElementById("itemBox");

  if (type === "money") {
    money.style.display = "block";
    item.style.display = "none";
  } else if (type === "item") {
    money.style.display = "none";
    item.style.display = "block";
  } else {
    money.style.display = "none";
    item.style.display = "none";
  }
}
