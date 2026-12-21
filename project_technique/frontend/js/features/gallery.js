import { readResponse } from "../api/http.js";
import { showError } from "../utils/errors.js";
import { toast } from "../ui/toast.js";

const API_URL = new URL("../backend/API/artworks.php", window.location.href);
const formSection = document.getElementById("artwork-form-section");
const form = document.getElementById("artwork-form");
const grid = document.getElementById("artwork-grid");
const imageInput = document.getElementById("artwork-image");
const preview = document.getElementById("artwork-preview");

function resetArtworkForm() {
    form.reset();
    form.elements.id.value = "";
    form.elements.image.required = true;
    preview.src = "";
    preview.classList.add("hidden");
    document.getElementById("artwork-form-title").textContent = "Nouvelle œuvre";
    document.getElementById("artwork-submit").textContent = "Enregistrer";
    formSection.classList.add("hidden");
}

async function request(method = "GET", body) {
    const options = { method };
    if (body) {
        options.body = body;
        if (!(body instanceof FormData)) {
            options.headers = { "Content-Type": "application/json" };
        }
    }

    return readResponse(await fetch(API_URL, options));
}

function createArtworkCard(artwork) {
    const card = document.createElement("article");
    card.className = "overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm";

    const image = document.createElement("img");
    image.src = `../backend/data/gallery_uploads/${encodeURIComponent(artwork.image)}`;
    image.alt = artwork.title;
    image.className = "h-52 w-full bg-slate-100 object-cover";

    const content = document.createElement("div");
    content.className = "p-4";
    const title = document.createElement("h3");
    title.className = "text-lg font-semibold text-slate-900";
    title.textContent = artwork.title;
    const artist = document.createElement("p");
    artist.className = "text-sm text-slate-500";
    artist.textContent = artwork.artist;
    const description = document.createElement("p");
    description.className = "mt-3 whitespace-pre-wrap text-sm text-slate-700";
    description.textContent = artwork.description || "Aucune description.";
    const buttons = document.createElement("div");
    buttons.className = "mt-4 flex gap-2";

    const edit = document.createElement("button");
    edit.type = "button";
    edit.textContent = "Modifier";
    edit.className = "rounded-md border border-slate-300 px-3 py-2 text-sm hover:bg-slate-50";
    edit.addEventListener("click", () => {
        form.elements.id.value = artwork.id;
        form.elements.title.value = artwork.title;
        form.elements.artist.value = artwork.artist;
        form.elements.description.value = artwork.description || "";
        form.elements.image.required = false;
        document.getElementById("artwork-form-title").textContent = "Modifier l'œuvre";
        document.getElementById("artwork-submit").textContent = "Enregistrer les changements";
        preview.src = image.src;
        preview.classList.remove("hidden");
        formSection.classList.remove("hidden");
        form.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    const remove = document.createElement("button");
    remove.type = "button";
    remove.textContent = "Supprimer";
    remove.className = "rounded-md border border-red-200 px-3 py-2 text-sm text-red-700 hover:bg-red-50";
    remove.addEventListener("click", async () => {
        if (!window.confirm(`Supprimer « ${artwork.title} » ?`)) return;
        try {
            const result = await request("DELETE", JSON.stringify({ id: artwork.id }));
            toast(result.message);
            await loadArtworks();
        } catch (error) {
            showError(error);
        }
    });

    buttons.append(edit, remove);
    content.append(title, artist, description, buttons);
    card.append(image, content);
    return card;
}

async function loadArtworks() {
    const artworks = await request();
    if (!Array.isArray(artworks)) {
        throw new Error("La liste des œuvres reçue du serveur n'est pas valide.");
    }

    if (artworks.length === 0) {
        const message = document.createElement("p");
        message.className = "rounded-lg border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 sm:col-span-2 lg:col-span-3";
        message.textContent = "Aucune œuvre pour le moment.";
        grid.replaceChildren(message);
        return;
    }
    grid.replaceChildren(...artworks.map(createArtworkCard));
}

export function initGallery() {
    document.getElementById("btn-show-artwork-form").addEventListener("click", () => {
        resetArtworkForm();
        formSection.classList.remove("hidden");
        form.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    document.getElementById("artwork-cancel").addEventListener("click", resetArtworkForm);
    imageInput.addEventListener("change", () => {
        const file = imageInput.files[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove("hidden");
    });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const button = document.getElementById("artwork-submit");
        button.disabled = true;
        try {
            const result = await request("POST", new FormData(form));
            toast(result.message);
            resetArtworkForm();
            await loadArtworks();
        } catch (error) {
            showError(error);
        } finally {
            button.disabled = false;
        }
    });

    loadArtworks().catch((error) => showError(error));
}
