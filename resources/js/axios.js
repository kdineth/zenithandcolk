import axios from 'axios';

function readMeta(name, fallback = '') {
  const el = document.querySelector(`meta[name="${name}"]`);
  return el ? el.getAttribute('content') : fallback;
}

const API_BASE  = readMeta('api-base', window.location.origin);
const API_TOKEN = readMeta('api-token', ''); // from session via meta tag

// One shared axios instance
const api = axios.create({
  baseURL: `${API_BASE}/api`,
  timeout: 15000,
  headers: {
    'Accept': 'application/json',
  },
});

// Attach Bearer automatically if token exists
api.interceptors.request.use((config) => {
  if (API_TOKEN && !config.headers.Authorization) {
    config.headers.Authorization = `Bearer ${API_TOKEN}`;
  }
  return config;
});

// Handle 401/419 → bounce to login
api.interceptors.response.use(
  (res) => res,
  (err) => {
    const status = err?.response?.status;
    if (status === 401 || status === 419) {
      // choose where to send user
      window.location.href = '/login';
    }
    return Promise.reject(err);
  }
);

export default api;
