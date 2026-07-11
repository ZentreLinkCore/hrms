const makeDraggable = (modal: HTMLElement | null): void => {
    if (!modal) return;
    const header = modal.querySelector('.draggable-header') as HTMLElement | null;
    if (!header) return;
    let isDragging = false;
    let startX = 0, startY = 0, initialX = 0, initialY = 0;

    header.addEventListener('mousedown', (e: MouseEvent) => {
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        initialX = modal.getBoundingClientRect().left;
        initialY = modal.getBoundingClientRect().top;
    });

    document.addEventListener('mousemove', (e: MouseEvent) => {
        if (isDragging) {
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            modal.style.transform = `translate(${initialX + dx}px, ${initialY + dy}px)`;
        }
    });

    document.addEventListener('mouseup', () => {
        isDragging = false;
    });
};

export default makeDraggable;
