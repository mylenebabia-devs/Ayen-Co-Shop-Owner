(function () {
  // Mobile sidebar
  var menuBtn = document.getElementById('menuBtn');
  var sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) {
    menuBtn.addEventListener('click', function () { sidebar.classList.toggle('open'); });
  }

  // Keep each Customize menu above every table row, including ST1–ST5.
  // The menu is temporarily attached to <body> while open, so table-cell
  // borders, stacking contexts and horizontal scrollbars cannot block links.
  var activeMenu = null;
  var activeButton = null;
  var originalParent = null;
  function closeMenus() {
    if (!activeMenu) return;
    activeMenu.classList.remove('show', 'open-up', 'portal-menu');
    activeMenu.style.left = '';
    activeMenu.style.top = '';
    activeMenu.style.bottom = '';
    if (originalParent) originalParent.appendChild(activeMenu);
    if (activeButton) {
      activeButton.setAttribute('aria-expanded', 'false');
      var row = activeButton.closest('tr');
      if (row) row.classList.remove('menu-open-row');
    }
    activeMenu = activeButton = originalParent = null;
  }
  function positionMenu() {
    if (!activeMenu || !activeButton) return;
    var btn = activeButton.getBoundingClientRect();
    var width = activeMenu.offsetWidth;
    var height = activeMenu.offsetHeight;
    var left = Math.max(8, Math.min(btn.left + btn.width / 2 - width / 2, window.innerWidth - width - 8));
    var spaceBelow = window.innerHeight - btn.bottom;
    var spaceAbove = btn.top;
    var up = spaceBelow < height + 12 && spaceAbove > spaceBelow;
    activeMenu.classList.toggle('open-up', up);
    activeMenu.style.left = left + 'px';
    activeMenu.style.top = (up ? Math.max(8, btn.top - height - 7) : Math.min(window.innerHeight - height - 8, btn.bottom + 7)) + 'px';
  }
  document.querySelectorAll('.product-table .dd-btn').forEach(function (btn) {
    btn.setAttribute('aria-expanded', 'false');
    btn.addEventListener('click', function (event) {
      event.stopPropagation();
      if (activeButton === btn) { closeMenus(); return; }
      closeMenus();
      var menu = btn.parentElement.querySelector('.dd-menu');
      if (!menu) return;
      activeButton = btn;
      activeMenu = menu;
      originalParent = menu.parentElement;
      document.body.appendChild(menu);
      menu.classList.add('portal-menu', 'show');
      btn.setAttribute('aria-expanded', 'true');
      var row = btn.closest('tr');
      if (row) row.classList.add('menu-open-row');
      positionMenu();
    });
  });
  document.addEventListener('click', function (event) {
    if (activeMenu && !activeMenu.contains(event.target) && !activeButton.contains(event.target)) closeMenus();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeMenus();
  });
  window.addEventListener('resize', positionMenu);
  window.addEventListener('scroll', function (event) {
    if (activeMenu && event.target !== activeMenu) positionMenu();
  }, true);

  // Confirm before delete
  document.querySelectorAll('[data-confirm]').forEach(function (a) {
    a.addEventListener('click', function (ev) {
      if (!window.confirm(a.getAttribute('data-confirm'))) ev.preventDefault();
    });
  });

  // Picture preview
  document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var box = document.querySelector(inp.getAttribute('data-preview'));
      if (!box || !inp.files || !inp.files[0]) return;
      var url = URL.createObjectURL(inp.files[0]);
      box.innerHTML = '<img alt="Preview" src="' + url + '">';
    });
  });

 // Featured collection gallery: manual arrows and gentle automatic advance.
var gallery = document.getElementById('bagCarousel');

if (gallery) {
    var cards = gallery.querySelectorAll('.bag-slide');

    var scrollByCard = function (direction) {
        if (!cards.length) return;
        gallery.scrollBy({
            left: direction * (cards[0].getBoundingClientRect().width + 16),
            behavior: 'smooth'
        });
    };

    document.querySelectorAll('[data-slide]').forEach(function (button) {
        button.addEventListener('click', function () {
            scrollByCard(button.dataset.slide === 'prev' ? -1 : 1);
        });
    });

    if (cards.length > 2 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var autoSlide = window.setInterval(function () {
            if (document.hidden || gallery.matches(':hover') || gallery.matches(':focus-within')) return;

            if (gallery.scrollLeft + gallery.clientWidth >= gallery.scrollWidth - 12) {
                gallery.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                scrollByCard(1);
            }
        }, 1500);

        window.addEventListener('pagehide', function () {
            window.clearInterval(autoSlide);
        });
    }
}

  // Success pop-up
  var modal = document.getElementById('flashModal');
  var ok = document.getElementById('flashOk');
  if (modal && ok) {
    ok.addEventListener('click', function () { modal.remove(); });
    ok.focus();
  }
})();
