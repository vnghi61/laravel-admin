<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use App\Models\Service;
use App\Models\News;
use Encore\Admin\Layout\Column;
use Encore\Admin\Layout\Content;
use Encore\Admin\Layout\Row;
use Encore\Admin\Widgets\InfoBox;

class HomeController extends Controller
{
    public function index(Content $content)
    {
        return $content
            ->title('Dashboard')
            ->description('Thống kê tổng quan hệ thống')
            ->row(function (Row $row) {
                $row->column(3, function (Column $column) {
                    $column->append(new InfoBox('Người dùng', 'users', 'blue', '/admin/users', User::count()));
                });
                
                $row->column(3, function (Column $column) {
                    $column->append(new InfoBox('Đặt lịch', 'calendar', 'green', '/admin/bookings', Booking::count()));
                });
                
                $row->column(3, function (Column $column) {
                    $column->append(new InfoBox('Dịch vụ', 'cogs', 'yellow', '/admin/services', Service::count()));
                });
                
                $row->column(3, function (Column $column) {
                    $column->append(new InfoBox('Tin tức', 'newspaper-o', 'red', '/admin/news', News::count()));
                });
            })
            ->row(function (Row $row) {
                $row->column(12, function (Column $column) {
                    $column->append($this->getBookingChart());
                });
            })
            ->row(function (Row $row) {
                $row->column(12, function (Column $column) {
                    $column->append('<div class="box"><div class="box-header"><h3>Booking gần đây</h3></div><div class="box-body">' . 
                        $this->getRecentBookings() . '</div></div>');
                });
            });
    }
    
    private function getRecentBookings()
    {
        $bookings = Booking::latest()->limit(5)->get();
        $html = '<table class="table table-striped"><tr><th>Khách hàng</th><th>Ngày</th><th>Trạng thái</th></tr>';
        foreach ($bookings as $booking) {
            $html .= '<tr><td>' . $booking->customer_name . '</td><td>' . $booking->booking_date . '</td><td>' . $booking->status . '</td></tr>';
        }
        return $html . '</table>';
    }
    
    private function getBookingChart()
    {
        $labels = [];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Booking::whereDate('created_at', $date)->count();
            $labels[] = $date->format('M d');
            $data[] = $count;
        }
        
        return '<div class="box">
            <div class="box-header"><h3>Booking 7 ngày gần đây</h3></div>
            <div class="box-body">
                <canvas id="bookingChart" width="400" height="100"></canvas>
            </div>
        </div>

        <script>
        setTimeout(function() {
            if (typeof Chart !== "undefined") {
                var ctx = document.getElementById("bookingChart");
                if (ctx) {
                    new Chart(ctx, {
                        type: "line",
                        data: {
                            labels: ["' . implode('", "', $labels) . '"],
                            datasets: [{
                                label: "Bookings",
                                data: [' . implode(',', $data) . '],
                                borderColor: "#3c8dbc",
                                backgroundColor: "rgba(60, 141, 188, 0.1)",
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            }
        }, 1000);
        </script>';
    }
}
