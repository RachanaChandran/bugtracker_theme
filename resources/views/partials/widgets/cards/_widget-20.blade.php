<!--begin::Card widget 20-->
<div class="card card-flush bgi-no-repeat bgi-size-contain bgi-position-x-end h-md-50 mb-5 mb-xl-10" style="background-color: #7a7a81ff;background-image:url('{{ asset(theme()->getMediaUrlPath() . 'patterns/vector-1.png') }}')">
	<!--begin::Header-->
	<div class="card-header pt-5">
		<!--begin::Title-->
		<div class="card-title d-flex flex-column justify-content-between">
			<!--begin::Amount-->
			<span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ $issue_count }}</span>
			<!--end::Amount-->
			<!--begin::Subtitle-->
			<span class="text-white opacity-75 pt-1 fw-semibold fs-6">Total Issues</span>
			<!--end::Subtitle-->
			
		</div>
		<div class="card-title d-flex flex-column justify-content-between">
			<!--begin::Amount-->
			<span class="fs-2hx fw-bold text-white me-2 lh-1 ls-n2">{{ $closed }}</span>
			<!--end::Amount-->
			<!--begin::Subtitle-->
			<span class="text-white opacity-75 pt-1 fw-semibold fs-6">Closed</span>
			<!--end::Subtitle-->
			
		</div>
		
		<!--end::Title-->
	</div>
	<!--end::Header-->
	<!--begin::Card body-->
	<div class="card-body d-flex align-items-end pt-0">
		<!--begin::Progress-->
		<div class="d-flex align-items-center flex-column mt-3 w-100">
			<div class="d-flex justify-content-between fw-bold fs-6 text-white opacity-75 w-100 mt-auto mb-2">
				<span>{{ $status_count }} Pending</span>
				<span>{{ $percent }}%</span>
			</div>
			<div class="h-8px mx-3 w-100 bg-white bg-opacity-50 rounded">
				<div class="bg-white rounded h-8px" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
			</div>
		</div>
		<!--end::Progress-->
		

	</div>
	
	<!--end::Card body-->
</div>
<div class="card-header pt-5">
	<div class="card-header pt-5">
		<h3 class="card-title">Bugs by Severity</h3>
	</div>
	<div class="card-body pt-5">
		<canvas id="severityDonutChart" style="height:500px;width:500px;"></canvas>
	</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
	document.addEventListener('DOMContentLoaded',function(){
		let ctx = document.getElementById('severityDonutChart').getContext('2d');
		const data = {
            labels: {!! json_encode($priorityCount->keys()) !!},
            datasets: [{
                data: {!! json_encode($priorityCount->values()) !!},
                backgroundColor: [
                    '#ef4444', // Critical
                    '#f59e0b', // Major
                    '#3b82f6', // Minor
                    '#10b981'  // Trivial
                ],
                borderWidth: 2,
                hoverOffset: 6
            }]
        };
		const config = {
            type: 'doughnut',
            data: data,
            options: {
                cutout: '65%',
                responsive: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 15, padding: 15 }
                    },
                    title: {
                        display: true,
                        text: 'Bug Severity Distribution',
                        font: { size: 15 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.parsed || 0;
                                let total = context.chart._metasets[0].total;
                                let percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        };

        new Chart(ctx, config);
	});
</script>
<!--end::Card widget 20-->
