var $primary = '#5A8DEE';
var $success = '#39DA8A';
var $danger = '#FF5B5C';
var $warning = '#FDAC41';
var $info = '#00CFDD';
var $label_color = '#475f7b';
var $primary_light = '#E2ECFF';
var $danger_light = '#ffeed9';
var $gray_light = '#828D99';
var $sub_label_color = "#596778";
var $radial_bg = "#e7edf3";


var themeColors = [$primary, $warning, $danger, $success, $info, $label_color];
//Get the context of the Chart canvas element we want to select




  // Donut Chart
  // ---------------------
  var donutChartOption = {
    chart: {
      width: 400,
      type: 'donut',
    },
    dataLabels: {
      enabled: false
    },
    
    series:JsonConteo,
    labels:JsonLista,

    stroke: {
      width: 0,
      lineCap: 'round',
    },
    colors: [$primary, $info, $success,$warning,$danger,$gray_light,$label_color],
    plotOptions: {
      pie: {
        donut: {
          size: '50%',
          labels: {
            show: true,
            name: {
              show: true,
              show: true,
              fontSize: '15px',
              colors: $sub_label_color,
              offsetY: 20,
              fontFamily: 'IBM Plex Sans',
            },
            value: {
              show: true,
              fontSize: '26px',
              fontFamily: 'Rubik',
              color: $label_color,
              offsetY: -20,
              formatter: function (val) {
                return val
              }
            },
            total: {
              show: true,
              label: 'Proyectos',
              color: $gray_light,
              formatter: function (w) {
                return w.globals.seriesTotals.reduce(function (a, b) {
                  return a + b
                }, 0)
              }
            }
          }
        }
      }
    },
    legend: {
      show: false
    }
  }

  var donutChart = new ApexCharts(
    document.querySelector("#donut-chart"),
    donutChartOption
  );

  donutChart.render();