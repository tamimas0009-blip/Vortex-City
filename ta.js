
  document.addEventListener("contextmenu", (e) => e.preventDefault());

  document.addEventListener("keydown", (e) => {
    const isDevToolsShortcut =
      e.key === "F12" ||
      (e.ctrlKey && e.shiftKey && ["I", "J", "C"].includes(e.key.toUpperCase())) ||
      (e.metaKey && e.altKey && ["I", "J", "C"].includes(e.key.toUpperCase()));

    if (isDevToolsShortcut) {
      e.preventDefault();
    }
  });
