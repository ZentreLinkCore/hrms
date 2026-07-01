import { ref, watch } from 'vue';

/**
 * A reactive ref synchronized with localStorage.
 * 
 * @param {string} key The localStorage key.
 * @param {*} defaultValue The default value if the key does not exist.
 * @returns {Ref} A reactive ref synchronized with localStorage.
 */
export function useLocalStorage(key, defaultValue) {
  const storedVal = localStorage.getItem(key);
  
  let initialValue = defaultValue;
  if (storedVal !== null) {
    try {
      initialValue = JSON.parse(storedVal);
    } catch {
      initialValue = storedVal;
    }
  }

  const value = ref(initialValue);

  watch(value, (newVal) => {
    if (newVal === null || newVal === undefined) {
      localStorage.removeItem(key);
    } else {
      localStorage.setItem(
        key,
        typeof newVal === 'object' ? JSON.stringify(newVal) : newVal
      );
    }
  }, { deep: true });

  return value;
}
