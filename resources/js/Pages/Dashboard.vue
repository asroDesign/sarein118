<template>
    <EstateAdminLayout>
        <div class="dashboard-legacy-content">
            <div v-if="slotIsLoaded">
                <slot name="dashboardContent"></slot>
            </div>
            <template v-else>
                <div class="page-title"><div><p class="overline">نمای کلی سامانه</p><h1>مدیریت املاک، یک‌جا و روشن</h1><p>آمار و ابزارهای مدیریتی سامانه را دنبال کنید.</p></div></div>
                <div class="metric-grid">
                    <article v-for="item in itemsData" :key="item.title" class="metric">
                        <div><span>{{ item.title }}</span><strong>{{ item.data }}</strong><small>بر اساس اطلاعات فعلی</small></div>
                        <span class="metric-icon mint"><span class="material-icons">{{ item.icon }}</span></span>
                    </article>
                </div>
                <div v-if="show" class="dashboard-columns">
                    <section class="panel"><h2>خلاصه وضعیت آگهی‌ها</h2><vue3-chart-js :id="PieChartData.id" :type="PieChartData.type" :data="PieChartData.data" :options="PieChartData.options" /></section>
                    <section class="panel"><h2>روند فعالیت</h2><vue3-chart-js :id="lineChartData.id" :type="lineChartData.type" :data="lineChartData.data" :options="lineChartData.options" /></section>
                </div>
            </template>
        </div>
    </EstateAdminLayout>
</template>

<script>
    import EstateAdminLayout from '@/Layouts/EstateAdminLayout.vue'
    import Vue3ChartJs from '@j-t-mcc/vue3-chartjs'

    export default {
        components: {
            EstateAdminLayout,
            Vue3ChartJs,
            // VuePersianDigit,
        },
        props: {
            profileStatus: Object,

            topMarketersChartDatasets: Object,
            topMarketersChartLabels: Array,

            events: Array,

            data: Array,

            devicesStatus: Object,

            devicesChartDatasets: Object,
            devicesChartLabels: Array,
        },
        data() {
            return {
                lineChartData:{
                    id: 'bar',
                    type: 'bar',
                    data:{
                        labels: [],
                        datasets: [
                            {
                                label: 'monthly course reports',
                                data: [],
                                borderColor: '#d02525',
                                backgroundColor: '#b50000',
                                fill: false
                            }
                        ]
                    },
                },
                PieChartData:{
                    id: 'doughnut',
                    type: 'doughnut',
                    data:{
                        labels: [],
                        datasets: [
                            {
                                label: 'course reports',
                                backgroundColor: [],
                                data: []
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'course reports'
                            }
                        },
                        maintainAspectRatio: false,
                        legend: {
                            labels: {
                                defaultFontFamily: 'IRANSans',
                            }
                        }
                    },
                },
                show:false,
                itemsData:[
                    {icon:'cast_for_education',title:'تعدادکل آگهی ها',data:this.data ? this.data.total_ads_count : '',style:' border-green-400 border text-green-600 bg-green-50'},
                    {icon:'done_all',title:'تعداد آگهی های فعال',data:this.data ? this.data.total_active_ads : '',style:' border-indigo-400 border text-indigo-600 bg-indigo-50'},
                    {icon:'monetization_on',title:'درآمد حاصل از آگهی',data:this.data ? this.data.total_earn+' ریال' : '',style:' border-red-400 border text-red-600 bg-red-50'},
                    {icon:'insert_invitation',title:'تعداد آگهی های امروز',data:this.data ? this.data.total_today_ads_count : '',style:' border-yellow-400 border text-yellow-600 bg-yellow-50'},

                ]
            }
        },
        mounted() {
            if (this.data){
                this.PieChartData.data.labels=this.data.pie.labels
                this.PieChartData.data.datasets=[this.data.pie.datasets]
                this.lineChartData.data.labels=this.data.line.labels
                this.lineChartData.data.datasets=[this.data.line.datasets]
                this.show=true
            }
        },
        computed: {
            slotIsLoaded() {
                return this.$slots.dashboardContent;
            }
        }
    }
</script>
