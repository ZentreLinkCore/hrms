export const printContent = (elementId: string): void => {
    const printContent = document.getElementById(elementId);
    if (!printContent) return;
    const newWindow = window.open('', '', 'width=1000,height=700');
    if (!newWindow) return;
    const style = document.querySelector('style')?.outerHTML || '';
    const link = document.querySelector('link')?.outerHTML || '';

    newWindow.document.write(`<html><head>${style}${link}</head><body>${printContent.outerHTML}</body></html>`);
    newWindow.document.close();
    newWindow.focus();
    newWindow.print();
};
