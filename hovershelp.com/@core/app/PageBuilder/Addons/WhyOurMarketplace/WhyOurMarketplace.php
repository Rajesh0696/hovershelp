<?php


namespace App\PageBuilder\Addons\WhyOurMarketplace;

use App\PageBuilder\Fields\ColorPicker;
use App\PageBuilder\Fields\Slider;
use App\PageBuilder\Fields\Text;
use App\PageBuilder\Fields\Textarea;
use App\PageBuilder\Traits\LanguageFallbackForPageBuilder;
use App\PageBuilder\Fields\Repeater;
use App\PageBuilder\Helpers\RepeaterField;


class WhyOurMarketplace extends \App\PageBuilder\PageBuilderBase
{
    use LanguageFallbackForPageBuilder;

    public function preview_image()
    {
        return 'home-page/why_our_marketplace.png';
    }

    public function admin_render()
    {
        $output = $this->admin_form_before();
        $output .= $this->admin_form_start();
        $output .= $this->default_fields();
        $widget_saved_values = $this->get_settings();


        $output .= Text::get([
            'name' => 'title',
            'label' => __('Title'),
            'value' => $widget_saved_values['title'] ?? null,
        ]);
        $output .= ColorPicker::get([
            'name' => 'title_text_color',
            'label' => __('Title Text Color'),
            'value' => $widget_saved_values['title_text_color'] ?? null,
            'info' => __('select color you want to show in frontend'),
        ]);
        $output .= Textarea::get([
            'name' => 'subtitle',
            'label' => __('Subtitle'),
            'value' => $widget_saved_values['subtitle'] ?? null,
        ]);

        $output .= Slider::get([
            'name' => 'padding_top',
            'label' => __('Padding Top'),
            'value' => $widget_saved_values['padding_top'] ?? 260,
            'max' => 500,
        ]);
        $output .= Slider::get([
            'name' => 'padding_bottom',
            'label' => __('Padding Bottom'),
            'value' => $widget_saved_values['padding_bottom'] ?? 190,
            'max' => 500,
        ]);
        $output .= ColorPicker::get([
            'name' => 'section_bg',
            'label' => __('Background Color'),
            'value' => $widget_saved_values['section_bg'] ?? null,
            'info' => __('select color you want to show in frontend'),
        ]);


        //repeater
        $output .= Repeater::get([
            'settings' => $widget_saved_values,
            'id' => 'contact_page_contact_info_01',
            'fields' => [
                [
                    'type' => RepeaterField::ICON_PICKER,
                    'name' => 'icon',
                    'label' => __('Icon')
                ],
                [
                    'type' => RepeaterField::TEXT,
                    'name' => 'title',
                    'label' => __('Title')
                ],
                [
                    'type' => RepeaterField::TEXTAREA,
                    'name' => 'description',
                    'label' => __('Details'),
                    'info' => __('new line count as a separate text')
                ],

            ]
        ]);


        $output .= $this->admin_form_submit_button();
        $output .= $this->admin_form_end();
        $output .= $this->admin_form_after();

        return $output;
    }
    

    public function frontend_render() : string
    {
        
        $settings = $this->get_settings();
        $title =$settings['title'];
        $title_text_color =$settings['title_text_color'];
        $title_start = preg_replace('~\\s+\\S+$~', '', $title);
        $explode = explode(" ",$title);
        $title_end = end($explode);
        $title1=str_replace("Why Kabhi Bhi Kahi Bhi?", "Why HoversHelp?", $title);
        $subtitle = $settings['subtitle'];

        $padding_top = $settings['padding_top'];
        $padding_bottom = $settings['padding_bottom'];
        $section_bg = $settings['section_bg'];
        $bg_classes = ['bg-electronics', 'bg-cleaning', 'bg-home-move', 'bg-painting', 'bg-salon', 'bg-it'];



        $repeater_data = $settings['contact_page_contact_info_01'];
        $why_our_marketplace_markup = '';

//         foreach ($repeater_data['title_'] as $key => $title) {
//             $inner_title = $title;
//             $icon = $repeater_data['icon_'][$key];
//             $description = $repeater_data['description_'][$key];
            

//             $why_our_marketplace_markup.= <<<SERVICE

//             <div class="col-lg-4 col-md-6 margin-top-30 marketplace-child">
//                 <div class="single-marketplace wow fadeInUp" data-wow-delay=".2s">
//                     <div class="icon">
//                         <i class="{$icon}"></i>
//                     </div>
//                     <div class="marketplace-contents">
//                         <h5 class="common-title">{$inner_title} </h5>
//                         <p class="common-para">{$description}</p>
//                     </div>
//                 </div>
//             </div>

// SERVICE;
//     }

$colors = [
    'rgb(252, 242, 230)',
    'rgb(252, 242, 230)',
    'rgb(252, 242, 230)',
    'rgb(252, 242, 230)',
    'rgb(252, 242, 230)',
    'rgb(252, 242, 230)',
];

$why_our_marketplace_markup = '';

foreach ($repeater_data['title_'] as $key => $title) {
    $inner_title = $title;
    if($inner_title =='Service Commitment')
    {
        $description1='We are dedicated to providing prompt, professional, and top-quality services with complete honesty and clarity. Every time you choose us, your comfort, safety, and satisfaction remain our highest priorities.';

    }elseif($inner_title =='Super Experience'){
       $description1='From booking to completion, we make your service journey effortless and worry-free. With expert professionals, quick support, and reliable quality, we deliver excellence in every interaction.';
    }elseif($inner_title =='User Data Secure'){
       $description1='Your privacy is our priority. We use advanced encryption to protect your data and store it securely. Your personal information is never shared with third parties without your explicit consent.';
    }elseif($inner_title =='Fast Service'){
       $description1='Count on us for prompt, on-time service. Our professionals are always ready to reach your doorstep quickly and finish the job without any unnecessary waiting.';
    }elseif($inner_title =='Secure Payment'){
       $description1='Pay with peace of mind. Our secure payment gateway supports various methods and guarantees that every transaction is seamless and safeguarded.';
    }elseif($inner_title =='Dedicated Support'){
       $description1='Our support team is always ready to help you—before, during, and after your service. Get quick responses, real solutions, and personalized assistance whenever you need.';
    }

    $icon = $repeater_data['icon_'][$key];
    $description = $repeater_data['description_'][$key];

    $bg_color = $colors[$key % count($colors)];

    $why_our_marketplace_markup .= <<<SERVICE

        <div class="col-lg-4 col-md-6 margin-top-30 marketplace-child">
            <div class="single-marketplace wow fadeInUp" data-wow-delay=".2s" style="background-color: {$bg_color}; border-radius: 12px; padding: 20px;">
                <div class="icon" style="background-color: black; color: white;">
                    <i class="{$icon}"></i>
                </div>
                <div class="marketplace-contents">
                    <h5 class="common-title">{$inner_title}</h5>
                    <p class="common-para">{$description1}</p>
                </div>
            </div>
        </div>

SERVICE;
}


return <<<HTML

    <!-- Marketplace area end -->
    <section class="margketplace-area" data-padding-top="{$padding_top}" data-padding-bottom="{$padding_bottom}" style="background-color:{$section_bg}">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-7 col-md-10">
                    <div class="section-title">
                        <h2 class="title"> {$title1} <span style="color:{$title_text_color}"></span> </h2>
                        <span class="section-para">From Home care to self-care – our trusted experts deliver swift, professional services to your doorstep at your convenience. Just one tap, and comfort comes to you.</span>
                    </div>
                </div>
            </div>
            <div class="row margin-top-20">
                {$why_our_marketplace_markup}
            </div>
        </div>
    </section>
    <!-- Marketplace area end -->
    
HTML;

}

    public function addon_title()
    {
        return __('Why Our Marketplace');
    }
}