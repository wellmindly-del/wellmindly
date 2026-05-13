(function (factory) {
  typeof define === "function" && define.amd ? define(factory) : factory();
})(function () {
  "use strict";

  // ---------- Utility ----------
  const camelize = (e) => {
      const t = e.replace(/[-_\s.]+(.)?/g, (e, t) => (t ? t.toUpperCase() : ""));
      return `${t.substr(0, 1).toLowerCase()}${t.substr(1)}`;
  };

  const getData = (e, t) => {
      try {
          return JSON.parse(e.dataset[camelize(t)]);
      } catch (o) {
          return e.dataset[camelize(t)];
      }
  };

  // -------- Fetch Events --------
  async function loadEvents() {
      try {
          const res = await fetch(
              "https://therapy.webvire.com/customer/fetchBookingsjs"
          );
          const json = await res.json();

          if (!json.status) return [];

          return json.data.map((ev) => ({
              id: ev.id,
              title: ev.title,
              start: ev.meeting_date + "T" + ev.start_time,
              end: ev.meeting_date + "T" + ev.end_time,
              description: ev.notes || "",
              className: ev.className || "text-info",
              location: ev.location || "",
              organizer: ev.organizer || "",
              allDay: false,
          }));
      } catch (err) {
          console.error("Failed loading events:", err);
          return [];
      }
  }

  // -------- Render Calendar --------
  const renderCalendar = (el, options) => {
      const config = window._.merge(
          {
              initialView: "dayGridMonth",
              weekNumberCalculation: "ISO",
              editable: true,
              direction: document.querySelector("html").getAttribute("dir"),
              headerToolbar: {
                  left: "prev,next today",
                  center: "title",
                  right: "dayGridMonth,timeGridWeek,timeGridDay",
              },
              buttonText: { month: "Month", week: "Week", day: "Day" },
          },
          options
      );

      const cal = new window.FullCalendar.Calendar(el, config);
      cal.render();
      return cal;
  };

  // -------- Modal Template --------
  const getTemplate = (n) => `
<div class="modal-header ps-card border-bottom border-translucent justify-content-between">
<div>
  <h4 class="modal-title text-body-highlight mb-0">${n.title}</h4>
</div>
<button type="button" class="btn p-1 fw-bolder" data-bs-dismiss="modal">
  <span class='fas fa-times fs-8'></span>
</button>
</div>

<div class="modal-body px-card pb-card pt-1 fs-9">
${
    n.extendedProps.description
        ? `
  <div class="mt-3 border-bottom pb-3 border-translucent">
    <h5 class='mb-0 text-body-secondary'>Description</h5>
    <p class="mb-0 mt-2">${n.extendedProps.description}</p>
  </div>`
        : ""
}

<div class="mt-4">
  <h5 class='mb-0 text-body-secondary'>Date & Time</h5>
  <p class="mb-1 mt-2">
    ${window.dayjs(n.start).format("dddd, MMM D, YYYY h:mm A")}
    ${n.end ? `– ${window.dayjs(n.end).format("h:mm A")}` : ""}
  </p>
</div>
</div>
`;

  // -------- APP Calendar Initialization --------
  const appCalendarInit = async () => {
      const calendarEl = document.querySelector("#appCalendar");
      const modalDetails = document.querySelector("#eventDetailsModal");
      const modalContent = document.querySelector("#eventDetailsModal .modal-content");

      if (!calendarEl) return;

      // Load Dynamic Events
      const apiEvents = await loadEvents();

      const calendar = renderCalendar(calendarEl, {
          headerToolbar: false,
          dayMaxEvents: 3,
          height: 800,
          stickyHeaderDates: false,
          eventTimeFormat: {
              hour: "numeric",
              minute: "2-digit",
              meridiem: true,
          },

          events: apiEvents,

          eventClick: (info) => {
              if (info.event.url) {
                  window.open(info.event.url, "_blank");
                  return false;
              }

              modalContent.innerHTML = getTemplate(info.event);
              new bootstrap.Modal(modalDetails).show();
          },
      });

      // Update Title
      function updateTitle(data) {
          document.querySelector(".calendar-title").textContent = data.viewTitle;
      }
      updateTitle(calendar.currentData);

      // Navigation Buttons
      document.addEventListener("click", (e) => {
          if (e.target.dataset.event === "prev") {
              calendar.prev();
              updateTitle(calendar.currentData);
          }
          if (e.target.dataset.event === "next") {
              calendar.next();
              updateTitle(calendar.currentData);
          }
          if (e.target.dataset.event === "today") {
              calendar.today();
              updateTitle(calendar.currentData);
          }
      });

      // Switch View (Month / Week / Day)
      document.querySelectorAll("[data-fc-view]").forEach((btn) => {
          btn.addEventListener("click", () => {
              const view = btn.dataset.fcView;
              calendar.changeView(view);

              document.querySelectorAll("[data-fc-view]").forEach((b) =>
                  b.classList.remove("active-view")
              );
              btn.classList.add("active-view");

              updateTitle(calendar.currentData);
          });
      });
  };

  window.phoenix?.utils?.docReady(appCalendarInit);
});


