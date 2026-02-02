/* global moment:false, Chart:false, Sparkline:false */

$(function () {
  'use strict'

  // Make dashboard widgets sortable
  $('.connectedSortable').sortable({
    placeholder: 'sort-highlight',
    connectWith: '.connectedSortable',
    handle: '.card-header, .nav-tabs',
    forcePlaceholderSize: true,
    zIndex: 999999
  })
  $('.connectedSortable .card-header').css('cursor', 'move')

  // Todo list
  $('.todo-list').sortable({
    placeholder: 'sort-highlight',
    handle: '.handle',
    forcePlaceholderSize: true,
    zIndex: 999999
  })

  // Summernote
  $('.textarea').summernote()

  // Date Range Picker
  $('.daterange').daterangepicker({
    ranges: {
      Today: [moment(), moment()],
      Yesterday: [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
      'Last 7 Days': [moment().subtract(6, 'days'), moment()],
      'Last 30 Days': [moment().subtract(29, 'days'), moment()],
      'This Month': [moment().startOf('month'), moment().endOf('month')],
      'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
    startDate: moment().subtract(29, 'days'),
    endDate: moment()
  })

  /* jQueryKnob */
  $('.knob').knob()

  // -----------------
  // jVectorMap Safe
  // -----------------
  var visitorsData = {
    US: 398, SA: 400, CA: 1000, DE: 500, FR: 760,
    CN: 300, AU: 700, BR: 600, IN: 800, GB: 320, RU: 3000
  }

  if ($('#world-map').length > 0) {
    $('#world-map').vectorMap({
      map: 'usa_en',
      backgroundColor: 'transparent',
      regionStyle: {
        initial: {
          fill: 'rgba(255,255,255,0.7)',
          'fill-opacity': 1,
          stroke: 'rgba(0,0,0,.2)',
          'stroke-width': 1,
          'stroke-opacity': 1
        }
      },
      series: {
        regions: [{
          values: visitorsData,
          scale: ['#ffffff', '#0154ad'],
          normalizeFunction: 'polynomial'
        }]
      },
      onRegionLabelShow: function (e, el, code) {
        if (visitorsData[code] !== undefined) {
          el.html(el.html() + ': ' + visitorsData[code] + ' new visitors')
        }
      }
    })
  }

  // ================================
  // Sparkline (Safe)
  // ================================
  if (typeof Sparkline !== "undefined") {

   if ($('#sparkline-1').length) {
  var sp1 = new Sparkline($('#sparkline-1')[0], { 
      width: 80, 
      height: 50,
      lineColor: '#d2e9ff',
      fillColor: 'rgba(255,255,255,0.4)',
      endColor: '#d2e9ff',
      spotColor: '#d2e9ff'
  })
  sp1.draw([1000, 1200, 920, 927, 931, 1027, 819, 930, 1021])
}

   if ($('#sparkline-2').length) {
  var sp2 = new Sparkline($('#sparkline-2')[0], {
    width: 80,
    height: 50,
    lineColor: '#d2e9ff',
    fillColor: 'rgba(210,233,255,0.8)',
    endColor: '#d2e9ff',
    spotColor: '#d2e9ff'
  });
  sp2.draw([515,519,520,522,652,810,370,627,319,630,921]);
}

   if ($('#sparkline-3').length) {
  var sp3 = new Sparkline($('#sparkline-3')[0], {
    width: 80,
    height: 50,
    lineColor: '#d2e9ff',
    fillColor: 'rgba(210,233,255,0.8)',
    endColor: '#d2e9ff',
    spotColor: '#d2e9ff'
  });
  sp3.draw([15,19,20,22,33,27,31,27,19,30,21]);
}

  }

  // Calendar
  if ($('#calendar').length)
    $('#calendar').datetimepicker({ format: 'L', inline: true })

  // Chat Scrollbar
  if ($('#chat-box').length)
    $('#chat-box').overlayScrollbars({ height: '250px' })

  // ---------------------
  // Chart.js (Safe Load)


  var salesChartData = {
    labels: ['January','February','March','April','May','June','July'],
    datasets: [
      {
        label: 'Digital Goods',
        backgroundColor: 'rgba(60,141,188,0.9)',
        borderColor: 'rgba(60,141,188,0.8)',
        pointRadius: false,
        data: [28,48,40,19,86,27,90]
      },
      {
        label: 'Electronics',
        backgroundColor: 'rgba(210,214,222,1)',
        borderColor: 'rgba(210,214,222,1)',
        pointRadius: false,
        data: [65,59,80,81,56,55,40]
      }
    ]
  }

  var salesChartOptions = {
    maintainAspectRatio: false,
    responsive: true,
    legend: { display: false }
  }

  // Line chart (revenue)
  if ($('#revenue-chart-canvas').length) {
    var salesChartCtx = $('#revenue-chart-canvas').get(0).getContext('2d')
    new Chart(salesChartCtx, {
      type: 'line',
      data: salesChartData,
      options: salesChartOptions
    })
  }

  // Donut chart
  if ($('#sales-chart-canvas').length) {
    var pieCtx = $('#sales-chart-canvas').get(0).getContext('2d')
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: ['Instore Sales','Download Sales','Mail-Order Sales'],
        datasets: [{ data: [30,12,20], backgroundColor: ['#f56954','#00a65a','#f39c12'] }]
      },
      options: { legend: { display: false }, maintainAspectRatio: false, responsive: true }
    })
  }

  // Line chart (sales graph)
  if ($('#line-chart').length) {
    var graphCtx = $('#line-chart').get(0).getContext('2d')
    new Chart(graphCtx, {
      type: 'line',
      data: {
        labels: ['2011 Q1','2011 Q2','2011 Q3','2011 Q4','2012 Q1','2012 Q2','2012 Q3','2012 Q4','2013 Q1','2013 Q2'],
        datasets: [{
          label: 'Digital Goods',
          fill: false,
          borderWidth: 2,
          borderColor: '#efefef',
          pointRadius: 3,
          data: [2666,2778,4912,3767,6810,5670,4820,15073,10687,8432]
        }]
      },
      options: {
        maintainAspectRatio: false,
        responsive: true,
        legend: { display: false }
      }
    })
  }

})  // <-- FINAL PROPER CLOSING
