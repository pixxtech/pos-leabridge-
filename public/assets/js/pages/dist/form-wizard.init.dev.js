"use strict";

$(function () {
  $("#basic-example").steps({
    headerTag: "h3",
    bodyTag: "section",
    transitionEffect: "slide",
    onFinished: function onFinished(event, currentIndex) {
      $('.wizard-form').submit();
    }
  }), $("#vertical-example").steps({
    headerTag: "h3",
    bodyTag: "section",
    transitionEffect: "slide",
    stepsOrientation: "vertical",
    onFinished: function onFinished(event, currentIndex) {
      $('.wizard-form').submit();
    }
  });
});