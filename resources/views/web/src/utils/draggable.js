const makeDraggable = (modal) => {
    if (!modal) return;
    const header = modal.querySelector('.draggable-header');
    if (!header) return;
    let isDragging = false;
    let startX, startY, initialX, initialY;

    header.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        initialX = modal.getBoundingClientRect().left;
        initialY = modal.getBoundingClientRect().top;
    });

    document.addEventListener('mousemove', (e) => {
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