import CryptoJS from 'crypto-js';
import Swal from 'sweetalert2';

const SECRET_KEY = import.meta.env.production.VITE_ENCRYPTION_KEY;

console.log("Check the VITE_APP_ENV:", import.meta.env.production.VITE_APP_ENV)

if (!SECRET_KEY) {
    if (import.meta.env.VITE_APP_ENV !== "production") {
        console.error("Missing encryption configuration (SECRET_KEY)");
    }
    
    Swal.fire({
        icon: "error",
        title: "Configuration Error",
        text: "A required configuration value is missing. Please contact the administrator."
    });
}

export const encryptData = (data) => {
    return CryptoJS.AES.encrypt(JSON.stringify(data), SECRET_KEY).toString();
};

export const decryptData = (ciphertext) => {
    try {
        const bytes = CryptoJS.AES.decrypt(ciphertext, SECRET_KEY);
        const decrypted = bytes.toString(CryptoJS.enc.Utf8);
        return JSON.parse(decrypted);
    } catch (e) {
        return null;
    }
};