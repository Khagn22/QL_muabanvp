(function () {
  function toFloat(val) {
    if (val === null || val === undefined || val === '') return 0;
    var s = String(val).trim();
    // If it has a comma and no dots, or dots come before commas, it's likely VN format (1.234,56)
    // For simplicity, if it contains a comma, we treat it as comma-decimal
    if (s.indexOf(',') !== -1) {
      s = s.replace(/\./g, '').replace(',', '.');
    } else {
      // It's likely standard float (1234.56) or just a number (1234)
      // We don't want to remove the dot if it's the decimal separator
      // BUT if it's "120.000", it's ambiguous. 
      // Most computer inputs/attributes should be standard floats.
      // If there's more than one dot, it MUST be thousand separators.
      var dots = s.split('.').length - 1;
      if (dots > 1) {
        s = s.replace(/\./g, '');
      }
      // If there's only one dot, we check if there are exactly 3 digits after it to guess thousand separator
      // BUT it's safer to just rely on parseFloat if we control the input.
    }
    var n = parseFloat(s);
    return isNaN(n) ? 0 : n;
  }

  function formatInt(n) {
    try {
      return Math.round(n).toLocaleString('vi-VN');
    } catch (e) {
      return String(Math.round(n));
    }
  }

  function updateRowTotal(row) {
    var qtyEl = row.querySelector('input[name="so_luong[]"]');
    var priceEl = row.querySelector('input[name="don_gia[]"]');
    var totalEl = row.querySelector('.line_total');

    var qty = toFloat(qtyEl ? qtyEl.value : 0);
    var price = toFloat(priceEl ? priceEl.value : 0);
    var total = qty * price;

    if (totalEl) totalEl.textContent = formatInt(total);
    row.dataset.lineTotal = String(total);
  }

  function updateTotals() {
    var table = document.getElementById('items_table');
    if (!table) return;

    var rows = table.querySelectorAll('tbody tr');
    var sum = 0;
    rows.forEach(function (row) {
      updateRowTotal(row);
      sum += toFloat(row.dataset.lineTotal || 0);
    });

    var vatEl = document.getElementById('thue_vat');
    var tongTruocEl = document.getElementById('tong_truoc_thue');
    var tienThueEl = document.getElementById('tien_thue');
    var tongSauEl = document.getElementById('tong_sau_thue');

    var tongTienEl = document.getElementById('tong_tien');

    if (vatEl && tongTruocEl && tienThueEl && tongSauEl) {
      var vat = toFloat(vatEl.value);
      var tax = sum * vat / 100;
      var total = sum + tax;

      tongTruocEl.textContent = formatInt(sum);
      tienThueEl.textContent = formatInt(tax);
      tongSauEl.textContent = formatInt(total);
    } else if (tongTienEl) {
      tongTienEl.textContent = formatInt(sum);
    }
  }

  function addRow() {
    var tpl = document.getElementById('item_row_tpl');
    var table = document.getElementById('items_table');
    if (!tpl || !table) return;

    var tbody = table.querySelector('tbody');
    var node = tpl.content.cloneNode(true);
    tbody.appendChild(node);
    updateTotals();
  }

  function removeRow(btn) {
    var row = btn.closest('tr');
    if (row) row.remove();
    updateTotals();
  }

  // Counter animation for stat values
  function animateCounter(element) {
    var target = parseInt(element.dataset.count, 10);
    if (isNaN(target)) return;

    var duration = 1500;
    var start = 0;
    var startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var progress = Math.min((timestamp - startTime) / duration, 1);
      var current = Math.floor(progress * target);
      element.textContent = current.toLocaleString('vi-VN');

      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        element.textContent = target.toLocaleString('vi-VN');
      }
    }

    requestAnimationFrame(step);
  }

  // Intersection Observer for animations
  function initScrollAnimations() {
    var observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');

          // Animate counters when visible
          var counter = entry.target.querySelector('.stat-value[data-count]');
          if (counter && !counter.dataset.animated) {
            counter.dataset.animated = 'true';
            animateCounter(counter);
          }
        }
      });
    }, observerOptions);

    document.querySelectorAll('.card').forEach(function (card) {
      observer.observe(card);
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    var addBtn = document.getElementById('add_item_btn');
    if (addBtn) {
      addBtn.addEventListener('click', function (e) {
        e.preventDefault();
        addRow();
      });
    }

    document.addEventListener('input', function (e) {
      if (e.target && (e.target.name === 'so_luong[]' || e.target.name === 'don_gia[]' || e.target.id === 'thue_vat')) {
        updateTotals();
      }
    });

    document.addEventListener('change', function (e) {
      if (e.target && e.target.classList.contains('sp_select')) {
        var opt = e.target.options[e.target.selectedIndex];
        if (!opt) return;

        var row = e.target.closest('tr');
        var priceEl = row.querySelector('input[name="don_gia[]"]');

        // Uu tien gia ban/gia nhap tu option data
        var gia = opt.getAttribute('data-gia') || opt.getAttribute('data-gia-ban') || opt.getAttribute('data-gia-nhap');
        if (priceEl && gia) {
          priceEl.value = gia;
        }
        updateTotals();
      }
    });

    document.addEventListener('click', function (e) {
      var removeBtn = e.target.closest('.remove_row_btn');
      if (removeBtn) {
        e.preventDefault();
        removeRow(removeBtn);
      }
    });

    updateTotals();

    // Initialize scroll animations
    initScrollAnimations();

    // Add smooth page load animation
    document.body.classList.add('loaded');
  });
})();

