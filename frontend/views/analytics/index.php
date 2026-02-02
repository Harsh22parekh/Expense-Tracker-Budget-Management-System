<?php
$this->title = 'Analytics';
$this->params['pageTitle'] = 'Analytics';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card p-3">
            <h6>Category Breakdown</h6>
            <canvas id="pieChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Monthly Trend</h6>
            <canvas id="lineChart"></canvas>
        </div>
    </div>
</div>

<?php $this->registerJs(<<<JS
// demo data
const pieCtx = document.getElementById('pieChart');
if (pieCtx) {
  new Chart(pieCtx, {
    type: 'pie',
    data: { labels:['Food','Travel','Bills','Shopping','Other'], datasets:[{data:[3000,1500,4200,5200,1000]}] }
  });
}

const lineCtx = document.getElementById('lineChart');
if (lineCtx) {
  new Chart(lineCtx, {
    type: 'line',
    data: { labels:['Jan','Feb','Mar','Apr','May'], datasets:[{label:'Spend', data:[2000,3000,2500,4000,4500], fill:false}] }
  });
}
JS
) ?>
