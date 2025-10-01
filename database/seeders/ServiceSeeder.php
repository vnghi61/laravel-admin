<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'name' => 'Cắt tóc nam',
                'price' => 50000,
                'category_id' => 1,
                'description' => 'Dịch vụ cắt tóc nam chuyên nghiệp giúp tạo nên kiểu tóc gọn gàng, hiện đại và phù hợp với khuôn mặt. Thợ cắt tóc giàu kinh nghiệm sẽ tư vấn để chọn kiểu tóc phù hợp với cá tính và xu hướng, mang lại sự tự tin, phong cách và thoải mái cho khách hàng. Đây không chỉ là việc cắt tóc mà còn là trải nghiệm thư giãn trong một không gian thân thiện.'
            ],
            [
                'name' => 'Cắt tóc nữ',
                'price' => 80000,
                'category_id' => 1,
                'description' => 'Dịch vụ cắt tóc nữ chuyên nghiệp với nhiều kiểu dáng hiện đại, từ tóc ngắn cá tính đến tóc dài nữ tính. Đội ngũ thợ tận tình tư vấn kiểu tóc phù hợp với khuôn mặt và phong cách sống của từng khách hàng. Khách hàng sẽ được trải nghiệm không gian thoải mái và dịch vụ chăm sóc tận tình để có diện mạo mới đầy tự tin.'
            ],
            [
                'name' => 'Nhuộm tóc',
                'price' => 200000,
                'category_id' => 1,
                'description' => 'Dịch vụ nhuộm tóc với bảng màu đa dạng, từ tông màu tự nhiên đến màu sắc nổi bật, cá tính. Sử dụng sản phẩm chất lượng cao, an toàn cho tóc và da đầu, giúp màu tóc bền đẹp lâu phai. Khách hàng sẽ được tư vấn lựa chọn màu nhuộm phù hợp với phong cách và xu hướng, tạo nên diện mạo mới đầy thu hút và tự tin.'
            ],
            [
                'name' => 'Uốn tóc',
                'price' => 300000,
                'category_id' => 1,
                'description' => 'Dịch vụ uốn tóc hiện đại mang đến mái tóc bồng bềnh, quyến rũ. Với kỹ thuật chuyên nghiệp, tóc được tạo sóng nhẹ nhàng, giữ nếp lâu dài và không gây hư tổn. Đội ngũ nhân viên tận tình tư vấn kiểu uốn phù hợp với khuôn mặt và phong cách cá nhân, giúp bạn sở hữu mái tóc thời trang, tự nhiên và dễ chăm sóc hàng ngày.'
            ],
            [
                'name' => 'Gội đầu',
                'price' => 30000,
                'category_id' => 1,
                'description' => 'Dịch vụ gội đầu không chỉ làm sạch tóc và da đầu mà còn mang đến cảm giác thư giãn thoải mái. Kết hợp massage nhẹ nhàng giúp lưu thông máu, giảm căng thẳng và cải thiện sức khỏe da đầu. Sử dụng sản phẩm chăm sóc tóc chất lượng cao, an toàn, đem lại mái tóc mềm mượt, thơm tho và dễ chịu suốt cả ngày dài.'
            ],
            [
                'name' => 'Massage mặt',
                'price' => 100000,
                'category_id' => 2,
                'description' => 'Dịch vụ massage mặt chuyên sâu giúp cải thiện tuần hoàn máu, thư giãn cơ mặt và giảm căng thẳng. Các động tác massage nhẹ nhàng kết hợp với tinh dầu dưỡng da mang lại làn da sáng khỏe, căng mịn và tràn đầy sức sống. Đây là liệu pháp lý tưởng để xua tan mệt mỏi sau những giờ làm việc căng thẳng, giúp bạn tươi trẻ hơn mỗi ngày.'
            ],
            [
                'name' => 'Massage toàn thân',
                'price' => 400000,
                'category_id' => 2,
                'description' => 'Dịch vụ massage toàn thân mang lại trải nghiệm thư giãn tuyệt vời, giúp giảm căng thẳng, đau nhức cơ và cải thiện tuần hoàn máu. Được thực hiện bởi đội ngũ chuyên viên chuyên nghiệp với kỹ thuật bài bản, liệu trình này không chỉ tốt cho sức khỏe mà còn giúp tinh thần thoải mái, cơ thể tràn đầy năng lượng và sức sống mới.'
            ],
            [
                'name' => 'Chăm sóc da cơ bản',
                'price' => 150000,
                'category_id' => 2,
                'description' => 'Dịch vụ chăm sóc da cơ bản bao gồm làm sạch sâu, tẩy tế bào chết và dưỡng ẩm. Đây là bước quan trọng giúp duy trì làn da khỏe mạnh, mịn màng và ngăn ngừa các vấn đề về da. Với sản phẩm an toàn, phù hợp nhiều loại da, dịch vụ mang lại sự thoải mái và làn da tươi mới, rạng rỡ sau mỗi lần trải nghiệm.'
            ],
            [
                'name' => 'Chăm sóc da chuyên sâu',
                'price' => 300000,
                'category_id' => 2,
                'description' => 'Dịch vụ chăm sóc da chuyên sâu giúp giải quyết các vấn đề về da như mụn, nám, lão hóa và khô ráp. Quy trình bao gồm làm sạch, tẩy da chết, massage, đắp mặt nạ dưỡng chất và các bước chăm sóc đặc biệt. Kết hợp với sản phẩm cao cấp và kỹ thuật chuyên nghiệp, liệu trình này giúp da cải thiện rõ rệt, mịn màng và tươi trẻ hơn.'
            ],
            [
                'name' => 'Trang điểm cô dâu',
                'price' => 2000000,
                'category_id' => 3,
                'description' => 'Dịch vụ trang điểm cô dâu chuyên nghiệp giúp bạn trở nên lộng lẫy, sang trọng trong ngày trọng đại. Đội ngũ makeup artist dày dặn kinh nghiệm sẽ tư vấn phong cách trang điểm phù hợp với gương mặt, trang phục và concept lễ cưới. Mỗi chi tiết đều được chăm chút tỉ mỉ, giúp cô dâu trở thành phiên bản đẹp nhất của chính mình.'
            ],
            [
                'name' => 'Trang điểm dự tiệc',
                'price' => 800000,
                'category_id' => 3,
                'description' => 'Dịch vụ trang điểm dự tiệc giúp bạn trở nên nổi bật và quyến rũ trong mọi bữa tiệc. Tùy vào phong cách cá nhân, các chuyên viên trang điểm sẽ tạo nên diện mạo lộng lẫy, sang trọng hoặc nhẹ nhàng tự nhiên. Sử dụng mỹ phẩm cao cấp, đảm bảo độ bền màu và giữ lớp makeup hoàn hảo trong suốt thời gian tham dự sự kiện.'
            ],
            [
                'name' => 'Trang điểm nhẹ nhàng',
                'price' => 400000,
                'category_id' => 3,
                'description' => 'Trang điểm nhẹ nhàng hướng đến phong cách tự nhiên, tươi trẻ và thanh thoát. Dịch vụ này phù hợp cho đi làm, đi học hoặc các buổi gặp gỡ thường ngày. Đội ngũ chuyên viên trang điểm sử dụng kỹ thuật tinh tế cùng sản phẩm chất lượng, mang lại gương mặt rạng rỡ, tự nhiên mà vẫn thu hút và đầy sức sống.'
            ],
            [
                'name' => 'Làm móng tay',
                'price' => 100000,
                'category_id' => 4,
                'description' => 'Dịch vụ làm móng tay chuyên nghiệp mang đến cho bạn bộ móng đẹp, chắc khỏe và thời trang. Từ cắt tỉa, chăm sóc đến sơn màu và trang trí, tất cả đều được thực hiện tỉ mỉ, đảm bảo an toàn vệ sinh. Với nhiều mẫu mã đa dạng, khách hàng có thể thoải mái lựa chọn phong cách phù hợp với cá tính và xu hướng thời trang.'
            ],
            [
                'name' => 'Làm móng chân',
                'price' => 120000,
                'category_id' => 4,
                'description' => 'Dịch vụ làm móng chân giúp đôi chân trở nên gọn gàng, sạch sẽ và thẩm mỹ hơn. Quy trình bao gồm cắt tỉa, làm sạch da chết và sơn màu theo sở thích. Với không gian thoải mái và dụng cụ được khử trùng sạch sẽ, khách hàng sẽ có trải nghiệm an toàn và hài lòng với kết quả sau mỗi lần làm móng.'
            ],
            [
                'name' => 'Vẽ móng nghệ thuật',
                'price' => 250000,
                'category_id' => 4,
                'description' => 'Dịch vụ vẽ móng nghệ thuật mang đến sự sáng tạo và độc đáo cho bộ móng của bạn. Với nhiều mẫu vẽ đa dạng, từ đơn giản tinh tế đến cầu kỳ nổi bật, khách hàng có thể chọn phong cách phù hợp. Thợ nail tay nghề cao sẽ thực hiện tỉ mỉ từng chi tiết, giúp bạn sở hữu bộ móng đẹp, độc nhất và thể hiện cá tính riêng biệt.'
            ],
            [
                'name' => 'Tẩy da chết body',
                'price' => 180000,
                'category_id' => 5,
                'description' => 'Dịch vụ tẩy da chết body giúp loại bỏ lớp tế bào chết, làm sạch sâu và kích thích tái tạo da mới. Sử dụng sản phẩm an toàn và các động tác massage nhẹ nhàng, dịch vụ mang lại làn da sáng mịn, mềm mại và khỏe mạnh. Đây là bước chăm sóc cần thiết để giữ cho làn da luôn tươi mới và hấp dẫn.'
            ],
            [
                'name' => 'Tẩy lông chân',
                'price' => 150000,
                'category_id' => 5,
                'description' => 'Dịch vụ tẩy lông chân an toàn, nhanh chóng và hiệu quả, giúp đôi chân mịn màng và thẩm mỹ hơn. Sử dụng sản phẩm chuyên dụng, không gây kích ứng da và đảm bảo vệ sinh. Khách hàng sẽ được trải nghiệm quy trình nhẹ nhàng, không đau rát và kết quả duy trì lâu dài, giúp bạn tự tin diện những trang phục yêu thích.'
            ],
            [
                'name' => 'Triệt lông toàn thân',
                'price' => 1200000,
                'category_id' => 5,
                'description' => 'Dịch vụ triệt lông toàn thân bằng công nghệ hiện đại giúp loại bỏ lông hiệu quả, an toàn và lâu dài. Liệu trình được thực hiện bởi đội ngũ chuyên viên có kinh nghiệm, đảm bảo không gây đau rát hay kích ứng da. Sau liệu trình, khách hàng sẽ có làn da mịn màng, tự tin và thoải mái trong mọi trang phục hàng ngày.'
            ],
            [
                'name' => 'Gội dưỡng sinh',
                'price' => 200000,
                'category_id' => 1,
                'description' => 'Dịch vụ gội dưỡng sinh kết hợp gội đầu và massage nhẹ nhàng, giúp lưu thông máu, thư giãn tinh thần và cải thiện sức khỏe da đầu. Sử dụng thảo dược thiên nhiên an toàn, dịch vụ này không chỉ giúp làm sạch tóc mà còn mang lại cảm giác thư giãn tuyệt vời, giải tỏa căng thẳng và tăng cường năng lượng cho cơ thể.'
            ],
            [
                'name' => 'Cắt tóc trẻ em',
                'price' => 40000,
                'category_id' => 1,
                'description' => 'Dịch vụ cắt tóc trẻ em thân thiện và nhanh chóng, giúp các bé có kiểu tóc gọn gàng, đáng yêu. Đội ngũ thợ cắt tóc kiên nhẫn, khéo léo và hiểu tâm lý trẻ nhỏ sẽ tạo ra trải nghiệm thoải mái cho bé. Không gian vui nhộn, an toàn và dịch vụ tận tình giúp các bé cảm thấy dễ chịu và phụ huynh yên tâm hơn.'
            ],
        ];

        foreach ($services as $service) {
            $service['slug'] = Str::slug($service['name']);
            $service['active'] = 1;
            $service['image'] = $this->getRandomImage();
            Service::create($service);
        }
    }

    private function getRandomImage()
    {
        $widths = [400, 500, 600, 700, 800];
        $heights = [300, 400, 500, 600];
        $categories = ['nature', 'city', 'abstract', 'people', 'animals', 'food', 'technology', 'sports'];

        $width = $widths[array_rand($widths)];
        $height = $heights[array_rand($heights)];
        $category = $categories[array_rand($categories)];
        $randomId = rand(1000, 9999);

        return "https://picsum.photos/{$width}/{$height}?random={$randomId}";
    }
}
