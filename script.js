const buttons = document.querySelectorAll(".buy-btn");

buttons.forEach(btn => {
    btn.addEventListener("click", () => {
        alert("🛒 Sản phẩm đã được thêm vào giỏ hàng!");
    });
});
