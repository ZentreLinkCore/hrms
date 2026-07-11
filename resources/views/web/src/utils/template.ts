import { onMounted, nextTick } from "vue";

export function useToggleMenu() {
  onMounted(async () => {
    await nextTick();

    const htmlElement = document.documentElement;
    let toggleButton = document.getElementById("nav-toggle-btn");
    let navbarHover = document.getElementById("navbarVerticalCollapse");

    function initializeListeners() {
      if (!toggleButton || !navbarHover) return;

      // Toggle sidebar collapse on click
      toggleButton.addEventListener("click", () => {
        htmlElement.classList.toggle("navbar-vertical-collapsed");
      });

      // Hover effect when collapsed
      ["mouseenter", "mouseleave"].forEach((event) => {
        navbarHover!.addEventListener(event, () => {
          if (htmlElement.classList.contains("navbar-vertical-collapsed")) {
            htmlElement.classList.toggle(
              "navbar-vertical-collapsed-hover",
              event === "mouseenter"
            );
          }
        });
      });
    }

    // If elements exist initially, add listeners
    if (toggleButton && navbarHover) {
      initializeListeners();
    } else {
      // Observe DOM changes to handle dynamically added elements
      const observer = new MutationObserver(() => {
        toggleButton = document.getElementById("nav-toggle-btn");
        navbarHover = document.getElementById("navbarVerticalCollapse");
        if (toggleButton && navbarHover) {
          initializeListeners();
          observer.disconnect(); // Stop observing once elements are found
        }
      });

      observer.observe(document.body, { childList: true, subtree: true });
    }
  });
}
