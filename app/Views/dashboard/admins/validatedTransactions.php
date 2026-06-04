<main class="admins-dashboard">
  <div class="container__">
    <div class="admins-dashboard__inner">
      <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>

      <section class="admins-dashboard__content">
        <h1 class="h1">List of pending transactions</h1>

        <div class="table-wrapper">
          <div class="table-container">
            <table id="adminsTable" class="table">
              <thead class="table-header">
                <tr class="table-row">
                  <th class="table-th">#</th>
                  <th class="table-th">Type</th>
                  <th class="table-th">Status</th>
                  <th class="table-th">Date</th>
                  <th class="table-th">Amount</th>
                  <th class="table-th">Info</th>
                </tr>
              </thead>
              <tbody class="table-body"></tbody>
            </table>
          </div>
        </div>

        <div class="pagination">
          <button id="prevPage" class="pagination-btn">Previous</button>
          <span id="pageInfo" class="pagination-info"></span>
          <button id="nextPage" class="pagination-btn">Next</button>
        </div>
      </section>
    </div>
  </div>
</main>

<style>
  /* --- Mise en page générale --- */
  .admins-dashboard__content {
    flex: 1;
    padding: 20px;
    overflow-x: auto;
  }

  h2 {
    margin-bottom: 15px;
  }

  /* --- Wrapper général du tableau (scroll horizontal global) --- */
  
</style>

<script>
  // --- Données factices ---
  const admins = Array.from({ length: 45 }, (_, i) => ({
    id: i + 1,
    type: i % 3 === 0 ? 'Deposit' : i % 3 === 1 ? 'Withdrawal' : 'Bonus',
    status: i % 3 === 0 ? 'Approved' : i % 3 === 1 ? 'Declined' : 'Pending',
    date: ` ${new Date(2025, 7, 11, 18, 22, 53 + i).toISOString().slice(0, 19).replace('T', ' ')}`,
    amount: Math.floor(Math.random() * 10000) + 1000,
    currency: 'EUR'
  }));

  // --- Pagination ---
  const rowsPerPage = 10;
  let currentPage = 1;

  const tbody = document.querySelector("#adminsTable tbody");
  const pageInfo = document.querySelector("#pageInfo");
  const prevBtn = document.querySelector("#prevPage");
  const nextBtn = document.querySelector("#nextPage");

  function renderTable() {
    tbody.innerHTML = "";
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = admins.slice(start, end);

    pageData.forEach(admin => {
      const tr = document.createElement("tr");
      const totalRows = Math.min(rowsPerPage, admins.length - start);
      const zIndex = Math.max(9, 9 + totalRows - (admin.id - start));
      tr.style.zIndex = zIndex;

      tr.innerHTML = `
        <td class="table-td">
          <p class="table-td__text">#${admin.id}</p>
        </td>
        <td class="table-td">
          <p class="table-td__text">${admin.type}</p>
        </td>
        <td class="table-td">
            <p class="table-td__text">${admin.status}</p>
        </td>
        <td class="table-td">
          <p class="table-td__text">${formatToTimestamp(admin.date)}</p>
        </td>
        <td class="table-td">
          <p class="table-td__text">${admin.currency} ${admin.amount}</p>
        </td>
        <td class="table-td">
          <button class="cpn-table__info-btn"  data-target="#info-modal">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
              <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
            </svg>
          </button>
        </td>
        
      `;

      tbody.appendChild(tr);
    });


    pageInfo.textContent = `Page ${currentPage} / ${Math.ceil(admins.length / rowsPerPage)}`;
    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = end >= admins.length;

    attachDropdownEvents();
  }

  // --- Dropdown ---
  function attachDropdownEvents() {
    document.querySelectorAll(".action-btn").forEach(btn => {
      btn.addEventListener("click", e => {
        e.stopPropagation();
        document.querySelectorAll(".dropdown").forEach(d => d.classList.remove("show"));
        btn.querySelector(".dropdown").classList.toggle("show");
      });
    });
  }

  document.addEventListener("click", () => {
    document.querySelectorAll(".dropdown").forEach(d => d.classList.remove("show"));
  });

  // --- Pagination events ---
  prevBtn.addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      renderTable();
    }
  });

  nextBtn.addEventListener("click", () => {
    if (currentPage * rowsPerPage < admins.length) {
      currentPage++;
      renderTable();
    }
  });

  function formatToTimestamp(date) {
    const d = new Date(date); // peut prendre un string ou timestamp
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    const hours = String(d.getHours()).padStart(2, '0');
    const minutes = String(d.getMinutes()).padStart(2, '0');
    const seconds = String(d.getSeconds()).padStart(2, '0');

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
  }



  renderTable();
</script>
