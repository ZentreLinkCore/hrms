let cache = {};

export const getFromCache = (key) => {
  return cache[key];
};

export const saveToCache = (key, value) => {
  cache[key] = value;
};

export const clearCache = () => {
  cache = {};
};