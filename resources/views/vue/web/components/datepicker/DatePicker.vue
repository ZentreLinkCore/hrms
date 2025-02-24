<template>
    <div class="datepicker">
      <input
        type="text"
        :value="formattedDate"
        @focus="showCalendar = true"
        placeholder="Select a date"
        class="datepicker-input"
        readonly
      />
      <transition name="fade">
        <div v-if="showCalendar" class="calendar">
          <header class="calendar-header">
            <button @click="prevMonth" class="nav-button">⟨</button>
            <h3>{{ monthNames[currentMonth] }} {{ currentYear }}</h3>
            <button @click="nextMonth" class="nav-button">⟩</button>
          </header>
          <div class="days">
            <div class="day" v-for="day in weekDays" :key="day">{{ day }}</div>
            <div
              class="date"
              v-for="date in dates"
              :key="date.date"
              @click="selectDate(date)"
              :class="{ selected: isSelected(date), disabled: !date.isCurrentMonth }"
            >
              {{ date.date }}
            </div>
          </div>
        </div>
      </transition>
    </div>
  </template>
  
  <script setup>
  import { ref, computed, onMounted } from 'vue';
  
  const showCalendar = ref(false);
  const currentDate = ref(new Date());
  const selectedDate = ref(null);
  
  const monthNames = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
  ];
  
  const weekDays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  
  const currentMonth = computed(() => currentDate.value.getMonth());
  const currentYear = computed(() => currentDate.value.getFullYear());
  
  const dates = computed(() => {
    const firstDay = new Date(currentYear.value, currentMonth.value, 1);
    const lastDay = new Date(currentYear.value, currentMonth.value + 1, 0);
    const datesArray = [];
  
    // Fill in the days of the month
    for (let day = 1; day <= lastDay.getDate(); day++) {
      datesArray.push({ date: day, isCurrentMonth: true });
    }
  
    // Fill in the days of the previous month
    const startDay = firstDay.getDay();
    const prevMonthDays = new Date(currentYear.value, currentMonth.value, 0).getDate();
    for (let day = prevMonthDays - startDay + 1; day <= prevMonthDays; day++) {
      datesArray.unshift({ date: day, isCurrentMonth: false });
    }
  
    // Fill in the days of the next month
    const nextMonthDays = 42 - datesArray.length;
    for (let day = 1; day <= nextMonthDays; day++) {
      datesArray.push({ date: day, isCurrentMonth: false });
    }
  
    return datesArray;
  });
  
  const formattedDate = computed(() => {
    if (!selectedDate.value) return '';
    return selectedDate.value.toLocaleDateString();
  });
  
  const selectDate = (date) => {
    if (date.isCurrentMonth) {
      selectedDate.value = new Date(currentYear.value, currentMonth.value, date.date);
    }
    showCalendar.value = false;
  };
  
  const isSelected = (date) => {
    return selectedDate.value && selectedDate.value.getDate() === date.date;
  };
  
  const prevMonth = () => {
    currentDate.value.setMonth(currentDate.value.getMonth() - 1);
  };
  
  const nextMonth = () => {
    currentDate.value.setMonth(currentDate.value.getMonth() + 1);
  };
  
  onMounted(() => {
    selectedDate.value = new Date();
  });
  </script>
  
  <style scoped>
  .datepicker {
    position: relative;
    width: 250px;
    font-family: Arial, sans-serif;
  }
  
  .datepicker-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
    transition: border-color 0.3s;
  }
  
  .datepicker-input:focus {
    border-color: #007bff;
    outline: none;
  }
  
  .calendar {
    position: absolute;
    background: white;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 10px;
    z-index: 10;
  }
  
  .calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
  }
  
  .nav-button {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
  }
  
  .nav-button:hover {
    color: #007bff;
  }
  
  .days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    margin-top: 10px;
  }
  
  .day {
    text-align: center;
    font-weight: bold;
    color: #666;
  }
  
  .date {
    text-align: center;
    padding: 10px;
    cursor: pointer;
    transition: background-color 0.3s;
  }
  
  .date.selected {
    background-color: #007bff;
    color: white;
    border-radius: 50%;
  }
  
  .date.disabled {
    color: #ccc;
    cursor: not-allowed;
  }
  
  .date:hover:not(.disabled) {
    background-color: #f0f0f0;
  }
  .fade-enter-active, .fade-leave-active {
    transition: opacity 0.3s;
  }
  .fade-enter, .fade-leave-to /* .fade-leave-active in <2.1.8 */ {
    opacity: 0;
  }
  </style>
  