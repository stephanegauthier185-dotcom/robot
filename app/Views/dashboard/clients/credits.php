<main class="clients-dashboard myaccount">
  <div class="clients-dashboard__inner">
    
    <?php require_once('app/Views/dashboard/clients/sidebar.php'); ?>
    
    <div class="clients-dashboard__body" id="app">
      <div class="pg-header-wrap">
        <h1 class="h1">Credits</h1>

        <button class="ask-credit-btn"  data-id="user-askCredit" data-dropdown="user-askCredit">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 1V9M9 5H1" stroke="#bdcde8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span>New credit</span>
        </button>
      </div>
      <section class="cpn-container pd">
        <table class="cpn-table">
          <thead>
            <tr>
              <th>#Id</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Date</th>
              <th>Info</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>#8003</td>
              <td>EUR 10000</td>
              <td> Approved </td>
              <td>2025-08-28</td>
              <td>
                <button class="cpn-table__info-btn" data-target="#info-modal">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
                    <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
                  </svg>
                </button>
              </td>
            </tr>
            <tr>
              <td>#8009</td>
              <td>EUR 10000</td>
              <td>closed</td>
              <td>2025-09-16</td>
              <td>
                <button class="cpn-table__info-btn" data-target="#info-modal">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
                    <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
                  </svg>
                </button>
              </td>
            </tr>
          
            <!-- <tr v-for="transaction in transactions">
              <td>#7948</td>
              <td>EUR 3020</td>
              <td>Declined</td>
              <td>2025-08-11 18:22:53</td>
              <td>
                <button class="cpn-table__info-btn"  data-target="#info-modal">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
                    <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
                  </svg>
                </button>
              </td>
            </tr>
            <tr v-for="transaction in transactions">
              <td>#7948</td>
              <td>EUR 3020</td>
              <td>Declined</td>
              <td>2025-08-11 18:22:53</td>
              <td>
                <button class="cpn-table__info-btn"  data-target="#info-modal">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
                    <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
                  </svg>
                </button>
              </td>
            </tr>
            <tr v-for="transaction in transactions">
              <td>#7948</td>
              <td>EUR 3020</td>
              <td>Approved</td>
              <td>2025-08-11 18:22:53</td>
              <td>
                <button class="cpn-table__info-btn"  data-target="#info-modal">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21.544 13.045C21.848 13.4713 22 13.6845 22 14C22 14.3155 21.848 14.5287 21.544 14.955C20.1779 16.8706 16.6892 21 12 21C7.31078 21 3.8221 16.8706 2.45604 14.955C2.15201 14.5287 2 14.3155 2 14C2 13.6845 2.15201 13.4713 2.45604 13.045C3.8221 11.1294 7.31078 7 12 7C16.6892 7 20.1779 11.1294 21.544 13.045Z" stroke="#a5a2a2" stroke-width="1.5"/>
                    <path d="M15 14C15 12.3431 13.6569 11 12 11C10.3431 11 9 12.3431 9 14C9 15.6569 10.3431 17 12 17C13.6569 17 15 15.6569 15 14Z" stroke="#a5a2a2" stroke-width="1.5"/>
                  </svg>
                </button>
              </td>
            </tr> -->
          </tbody>
        </table>
      </section>
    </div>
  </div>
</main>