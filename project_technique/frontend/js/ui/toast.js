export function toast(message, type = "success") 
{
    const container = document.getElementById("toast-container");
    const item = document.createElement("div");
    const color = type === "success" ? "bg-green-500" : "bg-red-500";

    item.className = `${color} px-5 py-4 text-white transition-opacity duration-500`;
    item.textContent = message;
    container.appendChild(item);

    setTimeout(() => {
        item.style.opacity = "0";
        setTimeout(() => item.remove(), 500);
    }, 3000);
}