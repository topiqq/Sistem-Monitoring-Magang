const BASE_API = "http://localhost/sister-server/api/";

async function api(endpoint, method = "GET", data = null) {
  let options = {
    method,
    headers: {
      Authorization: "Bearer " + localStorage.getItem("token"),
    },
  };

  // jika ada body data
  if (data) {
    options.headers["Content-Type"] = "application/json";

    options.body = JSON.stringify(data);
  }

  try {
    const res = await fetch(BASE_API + endpoint, options);

    const result = await res.json();

    // debugging
    console.log(result);

    return result;
  } catch (err) {
    console.error("API ERROR:", err);

    return [];
  }
}
