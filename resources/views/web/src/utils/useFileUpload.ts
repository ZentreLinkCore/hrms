/**
 * Helper function to prepare request data for API calls
 * Automatically handles file uploads by converting to FormData when needed
 * 
 * @param {Object} params - Request parameters
 * @returns {FormData|Object} - FormData if file present, otherwise original params
 */
export const prepareRequestData = (params: Record<string, any>): FormData | Record<string, any> => {
  // Check if there's a file to upload
  if (params.file && params.file instanceof File) {
    const formData = new FormData();
    formData.append('file', params.file);
    
    // Append other params to FormData
    Object.keys(params).forEach(key => {
      if (key !== 'file') {
        if (typeof params[key] === 'object' && params[key] !== null) {
          formData.append(key, JSON.stringify(params[key]));
        } else {
          formData.append(key, params[key]);
        }
      }
    });
    
    return formData;
  }
  
  // No file, return params as-is for JSON
  return params;
};
