import * as XLSX from 'xlsx';

export const exportTable = (tableId, filename, sheetName) => {
  const table = document.getElementById(tableId);
  if (table) {
    const workbook = XLSX.utils.table_to_book(table, { sheet: sheetName });
    XLSX.writeFile(workbook, filename);
  } else {
    console.error(`Table with ID '${tableId}' not found!`);
  }
};