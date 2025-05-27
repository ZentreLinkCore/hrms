import axios from 'axios'
import router from "@/app/routes"

// Determine the base URL based on the hostname
const getBaseURL = () => {
    if (window.location.hostname === 'localhost') {
        return 'http://localhost:8000/';
    } else {
        return 'http://192.168.100.19:8000/';
    }
};

const axiosInstance = axios.create({
    baseURL: getBaseURL(),
    withCredentials: true,
    withXSRFToken: true,
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    }
});

axiosInstance.interceptors.request.use(config => {
    const getAccess = JSON.parse(localStorage.getItem('access'));
    if (getAccess) {
        config.headers.Authorization = 'Bearer ' + getAccess.token;
    }
    
    if (config.data instanceof FormData) {
        config.headers['Content-Type'] = 'multipart/form-data';
    }
    return config;
}, error => {
    return Promise.reject(error);
});

axiosInstance.interceptors.response.use(response => {
    return response;
}, err => {
    const getAccess = JSON.parse(localStorage.getItem('access'));
    const error = {
        status: err.response.status,
        original: err,
        validation: {},
        message: null,
    }

    switch (err.response.status) {
        case 422:
            for(let field in err.response.data.validation_errors){
                error.validation[field] = err.response.data.validation_errors[field][0];
            }
            break;
        case 401:
            if(getAccess){
                localStorage.removeItem("access");
                router.push({ name: '500' });
            }
            break;
        default:
            break;
    }

    return Promise.reject(error);
});

window.axios = axiosInstance;