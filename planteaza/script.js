jQuery(document).ready(function(){
   /* 
   var svgHeight = jQuery(".header-svg").height();
   var headerHeight = jQuery(".header-content");
   headerHeight.height(svgHeight);
   jQuery(window).resize(function() {
        headerHeight.height(svgHeight);
   });
   jQuery(document).on("click", ".open-file", function(){
        jQuery(this).parent().parent().parent().find("input").trigger("click");
   });
   jQuery("#registration-form").on("submit", function(){
        $('#fericitModal').modal('show'); 
        $('#inregistrare').modal('hide'); 
   });
   */
   /*
   jQuery(document).ready(function(){
      var newWindowWidth = jQuery(window).width();
      var sliderArgs = {
        auto: false,
        //pause: 6000,
        pager: false,
        controls: true,
        minSlides: 1,
        maxSlides: 3,
        slideWidth: 250,
        slideMargin: 50,
        responsive: true,
        touchEnabled:false,
        nextSelector: '.slider_prev_m',
        prevSelector: '.slider_next_m',
        nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
        prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
      }
      var sliderArgs1300 = {
        auto: false,
        //pause: 6000,
        pager: false,
        controls: true,
        minSlides: 1,
        maxSlides: 3,
        slideWidth: 200,
        slideMargin: 30,
        responsive: true,
        touchEnabled:false,
        nextSelector: '.slider_prev_m',
        prevSelector: '.slider_next_m',
        nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
        prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
      }
      var Slider = jQuery('.slider').bxSlider(sliderArgs);
      var Slider1300 = jQuery('.slider').bxSlider(sliderArgs1300);
      if (newWindowWidth >= 1300) {
            Slider1300.reloadSlider();
      }
      
      
      function updateContainer() {
        //Slider.destroySlider();
        Slider.reloadSlider();
      }  
      //updateContainer();
      jQuery(window).resize(function() {
            updateContainer();
      });
      
    });
    */
    /*
    var slider;
    var windowWidth = jQuery(window).width();
    // If the only purpose of the windowWidth() function is to set the slide variables,
    // it can be renamed and rewritten to supply the full configuration object instead.
    function buildSliderConfiguration() {
    
        // When possible, you should cache calls to jQuery functions to improve performance.
        
        var numberOfVisibleSlides;
        var numberOfVisibleSlides2;
        var slideWidthVar;
    
        if (windowWidth < 420) {
            numberOfVisibleSlides = 1;
            numberOfVisibleSlides2 = 1;
            slideWidthVar = 250;
        } else if (windowWidth < 768) {
            numberOfVisibleSlides = 1;
            numberOfVisibleSlides2 = 1;
            slideWidthVar = 200;
        } else if (windowWidth < 1220) {
            numberOfVisibleSlides = 1;
            numberOfVisibleSlides2 = 2;
            slideWidthVar = 350;
        } else {
            numberOfVisibleSlides = 1;
            numberOfVisibleSlides2 = 3;
            slideWidthVar = 250;
        }
    
        return {            
            auto: false,
            //pause: 6000,
            pager: false,
            controls: true,
            minSlides: numberOfVisibleSlides,
            maxSlides: numberOfVisibleSlides2,
            slideWidth: slideWidthVar,
            slideMargin: 30,
            //responsive: true,
            touchEnabled:false,
            responsive: true,
            nextSelector: '.slider_prev_m',
            prevSelector: '.slider_next_m',
            nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
            prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
      
        };
    }
    
    // This function can be called either to initialize the slider for the first time
    // or to reload the slider when its size changes.
    function configureSlider() {
        var config = buildSliderConfiguration();
    
        //if (slider && slider.reloadSlider) {
            // If the slider has already been initialized, reload it.
            //slider.destroySlider(config);
            slider.reloadSlider(config);
        //} else {
            // Otherwise, initialize the slider.
            //slider = jQuery('.slider').bxSlider(config);
        //}
    }
    /*
    jQuery('.slider_prev_m').click(function () {
        var current = slider.getCurrentSlide();
        slider.goToPrevSlide(current) - 1;
    });
    
    jQuery('.slider_next_m').click(function () {
        var current = slider.getCurrentSlide();
        slider.goToNextSlide(current) + 1;
    });
    
    // Configure the slider every time its size changes.
    jQuery(window).on("orientationchange resize", configureSlider);
    // Configure the slider once on page load.
    configureSlider();
    */
    
    var bxSlider = jQuery(".slider").bxSlider();
    function bxInit() {
            var winSize = jQuery(window).width(),
            sizeID,
            slideWIDTH;
            
            if (winSize > 1250) {
                sizeID = 3;
                slideWIDTH = 280;
                    slider_config = {
                    minSlides: sizeID,
                    maxSlides: sizeID,
                    moveSlides: sizeID,
                    auto: false,
                    slideWidth: slideWIDTH,
                    slideMargin: 30,
                    preloadImages: 'all',
                    pager: false,
                    controls: true,
                    nextSelector: '.slider_prev_m',
                    prevSelector: '.slider_next_m',
                    nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
                    prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
                };
                bxSlider.reloadSlider(slider_config);
                console.log(slideWIDTH);
            } else if (winSize < 1250 && winSize > 991) {
                sizeID = 3;
                slideWIDTH = 300;
                slider_config = {
                    minSlides: sizeID,
                    maxSlides: sizeID,
                    moveSlides: sizeID,
                    auto: false,
                    slideWidth: 300,
                    slideMargin: 30,
                    preloadImages: 'all',
                    pager: false,
                    controls: true,
                    nextSelector: '.slider_prev_m',
                    prevSelector: '.slider_next_m',
                    nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
                    prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
                };
                bxSlider.reloadSlider(slider_config);
                console.log(slideWIDTH);
            } else if (winSize < 991 && winSize > 767) {
                sizeID = 3;
                slideWIDTH = 250;
                sizeID = 2;
                slideWIDTH = 300;
                slider_config = {
                    minSlides: sizeID,
                    maxSlides: sizeID,
                    moveSlides: sizeID,
                    auto: false,
                    slideWidth: slideWIDTH,
                    slideMargin: 30,
                    preloadImages: 'all',
                    pager: false,
                    controls: true,
                    nextSelector: '.slider_prev_m',
                    prevSelector: '.slider_next_m',
                    nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
                    prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
                };
                bxSlider.reloadSlider(slider_config);
            } else if (winSize < 767 && winSize >= 600) {
                
                sizeID = 2;
                slideWIDTH = 300;
                slider_config = {
                    minSlides: sizeID,
                    maxSlides: sizeID,
                    moveSlides: sizeID,
                    auto: false,
                    slideWidth: slideWIDTH,
                    slideMargin: 30,
                    preloadImages: 'all',
                    pager: false,
                    controls: true,
                    nextSelector: '.slider_prev_m',
                    prevSelector: '.slider_next_m',
                    nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
                    prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
                };
                bxSlider.reloadSlider(slider_config);    
            } else if (winSize <= 600 && winSize >= 100) {
                sizeID = 1;
                slideWIDTH = 500;
                slider_config = {
                    minSlides: sizeID,
                    maxSlides: sizeID,
                    moveSlides: sizeID,
                    auto: false,
                    slideWidth: slideWIDTH,
                    slideMargin: 30,
                    preloadImages: 'all',
                    pager: false,
                    controls: true,
                    nextSelector: '.slider_prev_m',
                    prevSelector: '.slider_next_m',
                    nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
                    prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
                };
                bxSlider.reloadSlider(slider_config); 
            } else {
                sizeID = 3;
                slideWIDTH = 270;
            }
            
    }
    if (jQuery(".slider")[0]) {
        bxInit();
    }
    jQuery(window).on('resize', function(){
        if (jQuery(".slider")[0] == null) {
            bxInit();
        } else {
            bxInit();
        }
    });
    
    /*
    var carouselWidth = 640;
    var carousel = null;
    var carousel_Config = {
              minSlides: 1,
              maxSlides: 3,
              slideWidth: 250,
              slideMargin: 25,
              controls: true,
              pager: false,
              nextSelector: '.slider_prev_m',
              prevSelector: '.slider_next_m',
              nextText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.589999 1.41L5.17 6L0.59 10.59L2 12L8 6L2 5.24537e-07L0.589999 1.41Z" fill="#323232"/></svg>',
              prevText: '<svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.41 10.59L2.83 6L7.41 1.41L6 0L0 6L6 12L7.41 10.59Z" fill="#323232"/></svg>' 
            
    }

    if( jQuery(window).width() > carouselWidth) {
        if(carousel == null)
            jQuery('.slider').bxSlider(carousel_Config);
        else    
            jQuery('.slider').bxSlider(carousel_Config); 
    };

    jQuery(window).resize(function() {
        if( jQuery(window).width() > carouselWidth) {
            if(carousel == null)
                jQuery('.slider').bxSlider(Carousel_Config);
            else
                carousel.reloadSlider(); //reloading the slider if already instance present
        } else {
            if(carousel){
                jQuery('.slider').bxSlider(Carousel_Config);
                carousel = null;
            }
        }
    });
    */
    
  
    
    
});