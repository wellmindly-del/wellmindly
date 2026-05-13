// Global state management with localStorage fallback
const appState = {
  get therapist() {
    return localStorage.getItem('therapist');
  },
  set therapist(value) {
    if (value) {
      localStorage.setItem('therapist', value);
    } else {
      localStorage.removeItem('therapist');
    }
  },
  get service() {
    return localStorage.getItem('service');
  },
  set service(value) {
    if (value) {
      localStorage.setItem('service', value);
    } else {
      localStorage.removeItem('service');
    }
  }
};

// Therapist Selection Handler
function selectTherapist(card) {
  document.querySelectorAll('.therapist-card').forEach(c => c.classList.remove('selected'));
  card.classList.add('selected');
  
  const nameElement = card.querySelector('h5');
  const idInput = card.querySelector('input[type="hidden"]');
  
  if (!nameElement || !idInput) {
    console.error('Missing required elements in therapist card');
    return;
  }
  
  const name = nameElement.textContent;
  const thid = idInput.value;
  
  appState.therapist = thid;
  
  const finalurl = document.getElementById('finalsubmiturl')?.value;
  if (finalurl) {
    window.location.href = finalurl;
  } else {
    console.error('Final submit URL not found');
  }
}

// Service Form Submission
function submitService() {
  const serviceId = document.getElementById('services')?.value;
  if (serviceId) {
    document.getElementById('serviceform')?.submit();
  } else {
    console.error('No service selected');
  }
}

// Close Modal Handler
function closeModal() {
  document.getElementById('modal-data').style.display = 'none';
}

// Main DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
  
  // Service Cards Handler
  document.querySelectorAll('.service-card').forEach(card => {
    card.addEventListener('click', () => {
      const data = {
        src: card.getAttribute('data-src'),
        servicename: card.getAttribute('data-title'),
        serviceduration: card.getAttribute('data-duration'),
        servicedetail: card.getAttribute('data-detail'),
        price_outside: card.getAttribute('data-price_outside'),
        price_india: card.getAttribute('data-priceindia'),
        id: card.getAttribute('data-id')
      };

      // Update modal image
      const modalImage = document.getElementById('modalImage');
      if (modalImage) {
        modalImage.innerHTML = data.src 
          ? `<img src="${data.src}" alt="${data.servicename}">`
          : '<i class="fas fa-heartbeat"></i>';
      }

      // Update modal content
      const elements = {
        'servicename': data.servicename || 'N/A',
        'serviceduration': data.serviceduration || 'N/A',
        'servicedetail': data.servicedetail || 'No details available',
        'price_india': data.price_india || '0',
        'price_outside': data.price_outside || '0'
      };

      Object.entries(elements).forEach(([id, value]) => {
        const element = document.getElementById(id);
        if (element) element.textContent = value;
      });

      // Store service ID
      const servicesInput = document.getElementById('services');
      if (servicesInput && data.id) {
        servicesInput.value = data.id;
        appState.service = data.id;
        appState.therapist = null;
      }

      // Show modal
      const modal = document.getElementById('modal-data');
      if (modal) modal.style.display = 'block';
    });
  });

  // Close button handlers
  document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-target');
      const modal = document.getElementById(target);
      if (modal) modal.style.display = 'none';
    });
  });

  // Close modal on outside click
  window.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
      e.target.style.display = 'none';
    }
  });

  // === APPOINTMENT SCHEDULING ===
  initializeAppointmentScheduling();
});

// Appointment Scheduling Initialization
function initializeAppointmentScheduling() {
  const timeSlotsContainer = document.getElementById("time-slots");
  const confirmBtn = document.getElementById("confirm-btn");
  const confirmBox = document.getElementById("confirm-box");
  const confirmDetails = document.getElementById("confirm-details");
  const meetingDateInput = document.getElementById("meeting-date");
  const applyCoupon = document.getElementById("apply_coupan");
  const applySubscription = document.getElementById("apply_subscription");

  // Exit if not on appointment page
  if (!timeSlotsContainer) return;

  let selectedSlots = [];
  let selectedTime = null;

  // Coupon Application
  if (applyCoupon) {
    applyCoupon.addEventListener("click", async () => {
      const codeInput = document.getElementById("couponcode");
      const successMessage = document.getElementById("successmessge");
      
      if (!codeInput || !successMessage) return;
      
      const code = codeInput.value.trim();

      if (!code) {
        showMessage(successMessage, 'Coupon Code is Required', 'error');
        return;
      }


      try {
        const priceText = document.getElementById("price_india")?.textContent || "0";
        const price = parseFloat(priceText.replace(/[^\d.]/g, '')) || 0;
        const csrfToken = getCSRFToken();
        const response = await fetch("/apply/coupan", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
          },
          body: JSON.stringify({ coupon_id: code, price: price }),
        });

        const data = await response.json();
        
        if (response.ok) {
          showMessage(successMessage, data.message || "Coupon applied successfully.", 'success');
          const successCode = document.getElementById("successcode");
          if (successCode) successCode.value = code;
        } else {
          showMessage(successMessage, data.error || "Coupon not valid or already used.", 'error');
          codeInput.value = '';
        }
      } catch (error) {
        console.error('Coupon application error:', error);
        showMessage(successMessage, "Something went wrong. Please try again later.", 'error');
        codeInput.value = '';
      }
    });
  }

  // Generate Time Slots
  function generateTimeSlots(start = "09:00", end = "18:00", interval = 15) {
    const slots = [];
    let [hour, minute] = start.split(":").map(Number);
    const [endHour, endMinute] = end.split(":").map(Number);

    while (hour < endHour || (hour === endHour && minute < endMinute)) {
      const ampm = hour >= 12 ? "PM" : "AM";
      const displayHour = hour % 12 === 0 ? 12 : hour % 12;
      const displayMinute = String(minute).padStart(2, "0");
      const startLabel = `${displayHour}:${displayMinute} ${ampm}`;

      let nextHour = hour;
      let nextMinute = minute + interval;
      if (nextMinute >= 60) {
        nextMinute -= 60;
        nextHour++;
      }

      const endAmpm = nextHour >= 12 ? "PM" : "AM";
      const endHour12 = nextHour % 12 === 0 ? 12 : nextHour % 12;
      const endMinuteLabel = String(nextMinute).padStart(2, "0");
      const endLabel = `${endHour12}:${endMinuteLabel} ${endAmpm}`;

      const formatted = `${startLabel} - ${endLabel}`;
      const value24 = `${String(hour).padStart(2, "0")}:${displayMinute}`;

      slots.push({ label: formatted, value: value24 });

      minute += interval;
      if (minute >= 60) {
        minute -= 60;
        hour++;
      }
    }
    return slots;
  }

  // Render Time Slots with proper badge placement
  function renderTimeSlots(start, end, interval, booked, eachbooktiming) {
    const timeSlots = generateTimeSlots(start, end, interval);
    const neededSlots = Math.ceil(parseInt(eachbooktiming) / parseInt(interval));

    // Clear container
    timeSlotsContainer.innerHTML = "";

    // Create wrapper for better layout control
    const wrapper = document.createElement("div");
    wrapper.style.cssText = "grid-column: 1 / -1; display: flex; flex-direction: column; gap: 20px;";

    // Add info badge OUTSIDE the grid
    if (neededSlots > 1) {
      const infoBadge = document.createElement("div");
      infoBadge.className = "slot-info-badge";
      infoBadge.innerHTML = `
        <i class="fas fa-info-circle"></i>
        <span>${neededSlots} consecutive slots will be selected (${eachbooktiming} minutes total)</span>
      `;
      wrapper.appendChild(infoBadge);
    }

    // Create slots grid container
    const slotsGrid = document.createElement("div");
    slotsGrid.style.cssText = "display: grid; grid-template-columns: repeat(auto-fill, minmax(118px, 1fr)); gap: 14px;";

    // Add time slot buttons
    timeSlots.forEach((time, i) => {
      const btn = document.createElement("button");
      btn.className = "time-slot-btn slot-enter";
      btn.textContent = time.label;
      btn.type = "button";
      btn.style.animationDelay = `${i * 0.03}s`;

      const isBooked = booked.includes(time.value);
      
      if (isBooked) {
        btn.disabled = true;
        btn.title = "This slot is already booked";
      } else {
        btn.title = "Click to select this time slot";
      }

      btn.addEventListener("click", () => handleSlotSelection(i, timeSlots, booked, neededSlots, slotsGrid));

      slotsGrid.appendChild(btn);
    });

    wrapper.appendChild(slotsGrid);
    timeSlotsContainer.appendChild(wrapper);
  }

  // Handle Slot Selection
  function handleSlotSelection(startIndex, timeSlots, booked, neededSlots, slotsGrid) {
    // Check consecutive slot availability
    let availableCount = 0;
    for (let j = startIndex; j < startIndex + neededSlots && j < timeSlots.length; j++) {
      if (!booked.includes(timeSlots[j].value)) {
        availableCount++;
      } else {
        break;
      }
    }

    if (availableCount < neededSlots) {
      showAlert({
        icon: "warning",
        title: "Not Available",
        text: `Need ${neededSlots} consecutive slots. Only ${availableCount} available from this time.`
      });
      return;
    }

    // Clear previous selection
    slotsGrid.querySelectorAll(".time-slot-btn.active").forEach(b => {
      b.classList.remove("active");
      b.style.animation = "none";
    });
    
    selectedTime = timeSlots[startIndex].value;
    selectedSlots = timeSlots.slice(startIndex, startIndex + neededSlots);

    // Highlight selected slots with staggered animation
    selectedSlots.forEach((s, idx) => {
      const slotBtn = slotsGrid.children[startIndex + idx];
      
      if (slotBtn && slotBtn.classList.contains("time-slot-btn")) {
        setTimeout(() => {
          slotBtn.classList.add("active");
        }, idx * 80);
      }
    });

    // Enable confirm button
    if (confirmBtn) {
      confirmBtn.disabled = false;
      confirmBtn.style.animation = "pulseGlow 1s ease-in-out 2";
    }

    // Scroll to confirm button on mobile
    if (window.innerWidth <= 768) {
      setTimeout(() => {
        confirmBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }, 300);
    }
  }

  // Render Empty State
  function renderEmptyState(message = "Select a date to view available time slots") {
    timeSlotsContainer.innerHTML = `
      <div class="text-center text-muted py-5" style="grid-column: 1 / -1;">
        <i class="fas fa-clock fa-3x mb-3" style="color: var(--border-light);"></i>
        <p style="font-size: 1.1rem; color: var(--text-light);">${message}</p>
      </div>
    `;
  }

  // Render Loading State
  function renderLoadingState() {
    timeSlotsContainer.innerHTML = `
      <div class="text-center py-5" style="grid-column: 1 / -1;">
        <div class="loading-dots" style="font-size: 1.5rem; color: var(--primary-blue); display: inline-flex; gap: 8px;">
          <span style="width: 12px; height: 12px; border-radius: 50%; background: currentColor; animation: loadingDot 1.4s infinite ease-in-out both;"></span>
          <span style="width: 12px; height: 12px; border-radius: 50%; background: currentColor; animation: loadingDot 1.4s infinite ease-in-out both; animation-delay: -0.16s;"></span>
          <span style="width: 12px; height: 12px; border-radius: 50%; background: currentColor; animation: loadingDot 1.4s infinite ease-in-out both; animation-delay: -0.32s;"></span>
        </div>
        <p style="margin-top: 20px; color: var(--text-light);">Loading available slots...</p>
      </div>
    `;
  }

  // Fetch Schedule
  async function fetchSchedule() {
    renderLoadingState();
    
    try {
      const therapist = appState.therapist;
      const service = appState.service;
      const meetingDate = meetingDateInput?.value;

      if (!therapist || !service || !meetingDate) {
        console.error('Missing required data for schedule fetch');
        renderEmptyState("Please select a service and therapist first");
        return;
      }

      const csrfToken = getCSRFToken();
      const response = await fetch("available-schedule", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrfToken,
        },
        body: JSON.stringify({
          therapist: therapist,
          service: service,
          meetingDate: meetingDate,
        }),
      });

      const data = await response.json();

      if (data.error) {
        timeSlotsContainer.innerHTML = `
          <div class="alert alert-warning text-center" style="grid-column: 1 / -1;">
            <i class="fas fa-exclamation-triangle"></i> ${data.error}
          </div>
        `;
        return;
      }

      // Update UI with fetched data
      updateServiceInfo(data);

      renderTimeSlots(
        data.start,
        data.end,
        data.interval,
        data.bookedslot || [],
        data.eachbooktiming
      );

      // Log availability stats
      const totalSlots = generateTimeSlots(data.start, data.end, data.interval).length;
      const bookedCount = (data.bookedslot || []).length;
      console.log(`📅 Available: ${totalSlots - bookedCount}/${totalSlots} slots`);
      
    } catch (err) {
      console.error("Failed to load schedule:", err);
      timeSlotsContainer.innerHTML = `
        <div class="alert alert-danger text-center" style="grid-column: 1 / -1;">
          <i class="fas fa-exclamation-circle"></i> Failed to load schedule. Please try again.
        </div>
      `;
    }
  }

  // Update Service Information
  function updateServiceInfo(data) {
    const updates = {
      'servicename': data.service_name || "Service",
      'therapistname': data.therapist_name || "Therapist",
      'serviceduration': data.eachbooktiming ? `${data.eachbooktiming} mins` : "N/A",
      //'price_india': 'AED ' + (data.service_fee || '0')
      'price_india': (data.currency || data.currency_code || 'AED') + ' ' + (data.service_fee || '0')
    };

    Object.entries(updates).forEach(([id, value]) => {
      const element = document.getElementById(id);
      if (element) element.textContent = value;
    });
  }

  // Confirm Booking
  if (confirmBtn) {
    confirmBtn.addEventListener("click", async () => {

      if (selectedSlots.length === 0) {
        showAlert({
          icon: "warning",
          title: "Select a Slot",
          text: "Please select a time slot first."
        });
        return;
      }

      const date = meetingDateInput?.value;
      if (!date) {
        showAlert({
          icon: "warning",
          title: "Select Date",
          text: "Please select a date."
        });
        return;
      }

      const start = selectedSlots[0].label;
      const end = selectedSlots[selectedSlots.length - 1].label;

      const bookingData = {
        therapist_id: appState.therapist,
        service_id: appState.service,
        meeting_date: date,
        meeting_slot: `${start} - ${end}`,
        notes: document.getElementById("meeting-notes")?.value || "",
        coupon_id: validateCoupon(),
        subscription_code_id: document.getElementById("subscription_code_id")?.value || null,
        used_subscription: document.getElementById("used_subscription")?.value || 0
      };
	  


      try {
        const csrfToken = getCSRFToken();
        const response = await fetch("/book-therapy", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
          },
          body: JSON.stringify(bookingData),
        });

        const result = await response.json();

        if (response.ok) {
          showAlert({
            icon: "success",
            title: "Success!",
            text: result.message || "Booking confirmed successfully!"
          });

          if (confirmBox && confirmDetails) {
            confirmBox.classList.remove("d-none");
            confirmDetails.textContent = `${new Date(date).toDateString()} — ${start} to ${end}`;

            setTimeout(() => {
              confirmBox.classList.add("fade-out");
              setTimeout(() => {
                confirmBox.classList.add("d-none");
                confirmBox.classList.remove("fade-out");
              }, 500);
            }, 5000);
          }

          fetchSchedule();
        } else {
          showAlert({
            icon: "error",
            title: "Error",
            text: result.error || "Failed to confirm booking."
          });
        }
      } catch (error) {

        showAlert({
          icon: "error",
          title: "Error",
          text: "An error occurred while confirming your booking."
        });
      }
    });
  }

  // Date Change Handler
  if (meetingDateInput) {
    meetingDateInput.addEventListener("change", function () {
      const selectedDate = new Date(this.value);
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (selectedDate < today) {
        showAlert({
          icon: "warning",
          title: "Invalid Date",
          text: "Please select a current or future date."
        });
        
        this.value = today.toISOString().split('T')[0];
        return;
      }

      fetchSchedule();
    });

    // Initial fetch
    fetchSchedule();
  }
  

}

// Utility Functions
function getCSRFToken() {
  const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content"); 
  if (!token) throw new Error('CSRF token not found');
  return token;
}

function showMessage(element, message, type) {
  element.style.color = type === 'error' ? 'red' : 'green';
  element.textContent = message;
}

function showAlert(options) {
  if (typeof Swal !== 'undefined') {
    Swal.fire({
      icon: options.icon,
      title: options.title,
      text: options.text,
      confirmButtonColor: "#2563eb"
    });
  } else {
    alert(options.text);
  }
}

function validateCoupon() {
  const couponInput = document.getElementById("couponcode");
  const successCodeInput = document.getElementById("successcode");
  
  let coupon = couponInput?.value || "";
  const successcode = successCodeInput?.value || "";

  return (coupon && successcode === coupon) ? coupon : '';
}