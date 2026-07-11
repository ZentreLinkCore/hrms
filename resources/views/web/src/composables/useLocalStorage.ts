import { ref, watch, Ref } from 'vue';

/**
 * A reactive ref synchronized with localStorage.
 * 
 * @param {string} key The localStorage key.
 * @param {*} defaultValue The default value if the key does not exist.
 * @returns {Ref} A reactive ref synchronized with localStorage.
 */
export function useLocalStorage<T>(key: string, defaultValue: T): Ref<T> {
  const storedVal = localStorage.getItem(key);
  
  let initialValue = defaultValue;
  if (storedVal !== null) {
    try {
      initialValue = JSON.parse(storedVal);
    } catch {
      initialValue = storedVal as any;
    }
  }

  const value = ref(initialValue) as Ref<T>;

  watch(value, (newVal) => {
    if (newVal === null || newVal === undefined) {
      localStorage.removeItem(key);
    } else {
      localStorage.setItem(
        key,
        typeof newVal === 'object' ? JSON.stringify(newVal) : String(newVal)
      );
    }
  }, { deep: true });

  return value;
}
