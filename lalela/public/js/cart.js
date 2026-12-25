function saveCartToSession() {
    fetch("/update-cart", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
        },
        body: JSON.stringify({ cart: cart }) 
    }).then(response => response.json())
      .then(data => console.log("Cart saved to session:", data))
      .catch(error => console.error("Error saving cart:", error));
}

// Call this function whenever cart updates
document.addEventListener("DOMContentLoaded", function () {
    saveCartToSession();
});

document.querySelectorAll(".cart-quantity, .update-quantity, .remove-item").forEach(button => {
    button.addEventListener("click", function () {
        saveCartToSession();
    });
});


