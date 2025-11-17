<?php
global $post;
get_header();


?>
<div data-pause="600vh" class="sts-section" style="perspective:100px" data-minwidth="1100">
    <div class="sts-section" style="background:#FFF1FD;">
        <div class="custom-pos-center">
            <div>Scroll To Style</div>
            <div class="custom-title-1">Switching Screens</div>
            <div class="custom-scrolldown">
                Scroll Down
                <div>&darr;</div>
            </div>
        </div>
    </div>
    <div class="custom-screen-v custom-wh-100 custom-transition-700 custom-pos-top" data-persent="0,1" data-style="background-color:#FFF7B7; transform:translateY([100,0]%)">
        <div class="custom-progress custom-transition-300" data-persent="1,16" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Vertical 1</div>
    </div>
    <div class="custom-screen-v custom-wh-100 custom-transition-700 custom-pos-top" data-persent="15,16" data-style="background-color:#D0FDD6; transform:translateY([100,0]%)">
        <div class="custom-progress custom-transition-300" data-persent="16,30" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Vertical 2</div>
    </div>
    <div class="custom-screen-h custom-wh-100 custom-transition-700 custom-pos-top" data-persent="30,31" data-style="background-color:#DFF0FF; transform:translateX([100,0]%)">
        <div class="custom-progress custom-transition-300" data-persent="31,45" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Horizontal 1</div>
    </div>
    <div class="custom-screen-h custom-wh-100 custom-transition-700 custom-pos-top" data-persent="45,46" data-style="background-color:#FFE1E1; transform:translateX([100,0]%)">
        <div class="custom-progress custom-transition-300" data-persent="46,60" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Horizontal 2</div>
    </div>
    <div class="custom-screen-s custom-wh-100 custom-transition-700 custom-pos-top" data-persent="60,61" data-style="background-color:#FFF7B7; transform:scale([0,1]); opacity:[0,1];">
        <div class="custom-progress custom-transition-300" data-persent="61,75" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Scale 1</div>
    </div>
    <div class="custom-screen-s custom-wh-100 custom-transition-700 custom-pos-top" data-persent="75,76" data-style="background-color:#D0FDD6; transform:scale([0,1]); opacity:[0,1];">
        <div class="custom-progress custom-transition-300" data-persent="76,100" data-style="width:[0,100]%"></div>
        <div class="custom-pos-center custom-title-1">Scale 2</div>
    </div>
</div>

<?php get_footer();?>
