export default defineNuxtPlugin((nuxtApp) => {
  nuxtApp.$fetch = (url, options = {}) => {
    const token = process.client ? localStorage.getItem("token") : null;

    options.headers = {
      ...(options.headers || {}),
      Authorization: token ? `Bearer ${token}` : '',
      Accept: "application/json",
    };

    return $fetch(url, options);
  };
});
