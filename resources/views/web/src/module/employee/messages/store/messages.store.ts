import { defineStore } from "pinia";
import { useMessages } from "../composables/useMessages";

// Keep behavior identical while exposing a Pinia entrypoint for module structure parity.
export const useMessagesStore = defineStore("employeeMessages", () => {
    return useMessages();
});