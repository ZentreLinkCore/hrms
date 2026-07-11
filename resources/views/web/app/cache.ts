let cache: Record<string, any> = {};

export const getFromCache = (key: string): any => {
  return cache[key];
};

export const saveToCache = (key: string, value: any): void => {
  cache[key] = value;
};

export const clearCache = (): void => {
  cache = {};
};
