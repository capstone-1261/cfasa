document.addEventListener("DOMContentLoaded", () => {
	const header = document.querySelector(".site-header");
	const updateHeaderOnScroll = () => {
		if (header) header.classList.toggle("is-scrolled", window.scrollY > 0);
	};

	updateHeaderOnScroll();
	window.addEventListener("scroll", updateHeaderOnScroll, { passive: true });

	const nav = document.querySelector(".main-navigation");
	if (!nav) return;

	// 1. Mobile drawer toggle
	const mobileBtn = document.getElementById("menu-toggle");
	function updateMobileMenuHeight() {
		if (!nav.classList.contains("is-mobile-open")) return;

		const availableHeight = window.innerHeight - nav.getBoundingClientRect().top;
		nav.style.setProperty("--mobile-menu-height", `${Math.max(0, availableHeight)}px`);
	}

	function setMobileMenuOpen(isOpen) {
		nav.classList.toggle("is-mobile-open", isOpen);
		document.documentElement.classList.toggle("mobile-menu-open", isOpen);
		document.body.classList.toggle("mobile-menu-open", isOpen);

		if (mobileBtn) mobileBtn.setAttribute("aria-expanded", String(isOpen));
		if (isOpen) {
			updateMobileMenuHeight();
		} else {
			nav.style.removeProperty("--mobile-menu-height");
		}
	}

	if (mobileBtn) {
		mobileBtn.addEventListener("click", () => {
			const isOpen = mobileBtn.getAttribute("aria-expanded") === "true";
			setMobileMenuOpen(!isOpen);
		});
	}

	// 2. Inject accessible buttons into WordPress parent items
	const parentItems = nav.querySelectorAll(".menu-item-has-children");

	function closeAll(exceptLi = null) {
		parentItems.forEach((li) => {
			if (li !== exceptLi && !(exceptLi && li.contains(exceptLi))) {
				li.classList.remove("is-open");
				const btn = li.querySelector(":scope > .menu-item-row > .submenu-toggle");
				if (btn) btn.setAttribute("aria-expanded", "false");
			}
		});
	}

	parentItems.forEach((li, index) => {
		const link = li.querySelector(":scope > a");
		const submenu = li.querySelector(":scope > .sub-menu");
		if (!link || !submenu) return;

		const submenuId = submenu.id || `submenu-${index}`;
		submenu.id = submenuId;

		const btn = document.createElement("button");
		btn.type = "button";
		btn.className = "submenu-toggle";
		btn.setAttribute("aria-expanded", "false");
		btn.setAttribute("aria-controls", submenuId);
		btn.setAttribute("aria-label", `Toggle ${link.textContent.trim()} submenu`);
		btn.innerHTML =
			'<svg class="arrow nav-icon" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="m9.75 5.486.763.763-3.221 3.2243h2.4197l-.0063 1.0407H5.4883V6.2937h1.047L6.529 8.7103z" fill="#ffd02d"/><path id="dropdown-menu-indicator-icon-outer-ring" d="M8 1c3.866 0 7 3.134 7 7-.0006 3.8655-3.1343 7-7 7s-6.9995-3.1345-7-7c0-3.866 3.134-7 7-7M1.237 8c0-3.7371 3.0304-6.7676 6.7676-6.7676C11.7412 1.233 14.7699 4.2632 14.7699 8c-.0006 3.7364-3.0289 6.7648-6.7653 6.7653-3.7368 0-6.767-3.0286-6.7676-6.7653" fill-rule="evenodd" clip-rule="evenodd" fill="#ffd02d"/></svg>';

		const itemRow = document.createElement("div");
		itemRow.className = "menu-item-row";
		link.before(itemRow);
		itemRow.append(link, btn);

		// Click or Enter/Space to toggle
		btn.addEventListener("click", () => {
			const isOpen = btn.getAttribute("aria-expanded") === "true";
			closeAll(li);
			btn.setAttribute("aria-expanded", String(!isOpen));
			li.classList.toggle("is-open", !isOpen);
		});

		// Desktop hover
		li.addEventListener("mouseenter", () => {
			if (window.innerWidth >= 900) {
				closeAll(li);
				btn.setAttribute("aria-expanded", "true");
				li.classList.add("is-open");
			}
		});

		li.addEventListener("mouseleave", () => {
			if (window.innerWidth >= 900) {
				btn.setAttribute("aria-expanded", "false");
				li.classList.remove("is-open");
			}
		});

		// Close automatically when user Tabs out of this dropdown item
		li.addEventListener("focusout", (e) => {
			if (!li.contains(e.relatedTarget)) {
				btn.setAttribute("aria-expanded", "false");
				li.classList.remove("is-open");
			}
		});
	});

	// 3. Escape key & outside click
	nav.addEventListener("keydown", (e) => {
		if (e.key === "Escape") {
			const openLi = nav.querySelector("li.is-open");
			if (openLi) {
				const btn = openLi.querySelector(".submenu-toggle");
				closeAll();
				if (btn) btn.focus();
			} else if (nav.classList.contains("is-mobile-open")) {
				setMobileMenuOpen(false);
				if (mobileBtn) mobileBtn.focus();
			}
		}
	});

	document.addEventListener("click", (e) => {
		if (!nav.contains(e.target)) closeAll();
	});

	// Reset mobile menu if window resizes to desktop width
	window.addEventListener("resize", () => {
		if (window.innerWidth >= 900 && nav.classList.contains("is-mobile-open")) {
			setMobileMenuOpen(false);
			closeAll();
		} else {
			updateMobileMenuHeight();
		}
	});

	if (window.visualViewport) {
		window.visualViewport.addEventListener("resize", updateMobileMenuHeight);
	}

	// Close mobile menu when user Tabs completely out of the navigation
	nav.addEventListener("focusout", (e) => {
		if (window.innerWidth < 900 && !nav.contains(e.relatedTarget)) {
			setMobileMenuOpen(false);
			closeAll();
		}
	});
});


// SUB-NAVIGATION (Jump-to-page links)
document.addEventListener("DOMContentLoaded", () => {
	const subNavContainer = document.querySelector(".sub-navigation-container");
	if (!subNavContainer) return;

	const subNav = subNavContainer.querySelector(".sub-navigation");
	const subNavToggle = subNavContainer.querySelector(".sub-navigation-toggle");
	if (!subNav || !subNavToggle) return;

	const setSubNavOpen = (isOpen) => {
		subNav.classList.toggle("is-open", isOpen);
		subNavToggle.setAttribute("aria-expanded", String(isOpen));
	};

	subNavToggle.addEventListener("click", () => {
		const isOpen = subNavToggle.getAttribute("aria-expanded") === "true";
		setSubNavOpen(!isOpen);
	});

	subNavContainer.addEventListener("keydown", (event) => {
		if (event.key === "Escape" && subNav.classList.contains("is-open")) {
			setSubNavOpen(false);
			subNavToggle.focus();
		}
	});

	subNav.addEventListener("click", (event) => {
		if (event.target instanceof Element && event.target.closest("a")) {
			setSubNavOpen(false);
		}
	});

	document.addEventListener("click", (event) => {
		if (!subNavContainer.contains(event.target)) {
			setSubNavOpen(false);
		}
	});
});
