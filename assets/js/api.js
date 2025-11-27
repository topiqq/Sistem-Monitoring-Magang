const BASE_API = "http://localhost/sister-server/api/";

async function api(endpoint, method = "GET", data = null) {
    let options = { method };

    if (data) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(data);
    }

    try {
        const res = await fetch(BASE_API + endpoint, options);
        return await res.json();
    } catch (err) {
        console.error("API ERROR:", err);
        return { status: "error", message: "Tidak dapat terhubung ke server" };
    }
}
