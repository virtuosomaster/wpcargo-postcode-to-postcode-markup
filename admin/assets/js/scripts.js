jQuery(document).ready(function ($) {
  let WPCCP_URL = wpcptpm_ajax_obj.WPCCP_URL;
  let ajaxurl = wpcptpm_ajax_obj.ajaxurl;
  let postcodeData; // Variable to hold JSON data
  var restricted_origin = wpcptpm_ajax_obj.restricted_origin;
  var restricted_destination = wpcptpm_ajax_obj.restricted_destination;

  // Load JSON file
  load_json_data();
  function load_json_data() {
    $.getJSON(
      WPCCP_URL + "file/json/australian_postcodes.json",
      function (data) {
        postcodeData = data;

        // Origin
        $("#p2p_markup_origin, #p2p_markup_origin_update").on(
          "input",
          function () {
            let inputElement = $(this);
            let inputText = $(this).val().toUpperCase();

            let filteredSuggestions;

            if (inputElement.val().trim() === "") {
              let predictionsList = $("#citiesList");
              if (predictionsList) {
                predictionsList.remove();
              }

              return;
            } else {
              filteredSuggestions = postcodeData.filter((item) => {
                return (
                  item.postcode.startsWith(inputText) ||
                  item.locality.startsWith(inputText)
                );
              });

              filteredSuggestions = filteredSuggestions.filter(
                (item) => !restricted_origin.includes(item.id.toString())
              );
              displaySuggestions(filteredSuggestions, inputElement);
            }
          }
        );

        // Destination
        $("#p2p_markup_destination, #p2p_markup_destination_update").on(
          "input",
          function () {
            let inputElement = $(this);
            let inputText = $(this).val().toUpperCase();

            if (inputElement.val().trim() === "") {
              let predictionsList = $("#citiesList");
              if (predictionsList) {
                predictionsList.remove();
              }

              return;
            } else {
              let filteredSuggestions = postcodeData.filter((item) => {
                return (
                  item.postcode.startsWith(inputText) ||
                  item.locality.startsWith(inputText)
                );
              });
              filteredSuggestions = filteredSuggestions.filter(
                (item) => !restricted_destination.includes(item.id.toString())
              );
              displaySuggestions(filteredSuggestions, inputElement);
            }
          }
        );

        function displaySuggestions(suggestions, inputElement) {
          let id = inputElement.attr("id");
          let predictionsList = $("#citiesList");
          if (predictionsList) {
            predictionsList.remove();
          }
          // Hidden Input
          let post_code = $("#post_code_" + id);

          if (suggestions.length > 0) {
            let newPredictionsList = document.createElement("ul");
            newPredictionsList.id = "citiesList";

            suggestions.forEach((suggestion) => {
              let listItem = document.createElement("li");
              let icon = document.createElement("i");
              icon.className = "fas fa-map-marker";
              listItem.appendChild(icon);
              listItem.appendChild(
                document.createTextNode(
                  suggestion.postcode +
                    " - " +
                    suggestion.locality +
                    ", " +
                    suggestion.state
                )
              );
              listItem.addEventListener("click", function () {
                inputElement.val(suggestion.postcode);
                post_code.val(suggestion.postcode);
                newPredictionsList.remove();
              });

              newPredictionsList.appendChild(listItem);
            });

            inputElement.after(newPredictionsList);
          } else {
            predictionsList.text("No suggestions available");
          }
        }

        // *******************************************************************  Restrict Location ********************************************************

        $("#origin_postcode").on("input", function () {
          let inputElement = $(this);
          let inputText = $(this).val().toUpperCase();

          let filteredSuggestions;

          if (inputElement.val().trim() === "") {
            let predictionsList = $("#citiesList");
            if (predictionsList) {
              predictionsList.remove();
            }

            return;
          } else {
            filteredSuggestions = postcodeData.filter((item) => {
              return (
                item.postcode.startsWith(inputText) ||
                item.locality.startsWith(inputText)
              );
            });

            displaySuggestionsRes(filteredSuggestions, inputElement);
          }
        });

        $("#destination_postcode").on("input", function () {
          let inputElement = $(this);
          let inputText = $(this).val().toUpperCase();

          if (inputElement.val().trim() === "") {
            let predictionsList = $("#citiesList");
            if (predictionsList) {
              predictionsList.remove();
            }

            return;
          } else {
            let filteredSuggestions = postcodeData.filter((item) => {
              return (
                item.postcode.startsWith(inputText) ||
                item.locality.startsWith(inputText)
              );
            });
            displaySuggestionsRes(filteredSuggestions, inputElement);
          }
        });

        function displaySuggestionsRes(suggestions, inputElement) {
          let id = inputElement.attr("id");
          let predictionsList = $("#citiesList");
          if (predictionsList) {
            predictionsList.remove();
          }

          if (suggestions.length > 0) {
            let newPredictionsList = document.createElement("ul");
            newPredictionsList.id = "citiesList";

            suggestions.forEach((suggestion) => {
              let listItem = document.createElement("li");
              let icon = document.createElement("i");
              icon.className = "fas fa-map-marker";
              listItem.appendChild(icon);
              listItem.appendChild(
                document.createTextNode(
                  suggestion.postcode +
                    " - " +
                    suggestion.locality +
                    ", " +
                    suggestion.state
                )
              );
              listItem.addEventListener("click", function () {
                SaveToOption(suggestion.id, id);
                newPredictionsList.remove();
                inputElement.val("");
              });

              newPredictionsList.appendChild(listItem);
            });

            inputElement.after(newPredictionsList);
          } else {
            predictionsList.text("No suggestions available");
          }
        }

        function SaveToOption(ID, elementId) {
          let ajaxData = {
            action: "restricted_location",
            DataID: ID,
            elementId: elementId,
          };
          $.ajax({
            method: "post",
            url: ajaxurl,
            data: ajaxData,

            success: function (response) {
              console.log(response);
              window.location.reload();
            },
          });
        }
      }
    );
  }
  // *******************************************************************   WPCSR ADD LOCATION ********************************************************
  $("form.wpcptpm-add-markup-form").on("submit", function (e) {
    e.preventDefault();
    var p2p_markup_service = $("#p2p_markup_service").val();
    var p2p_markup_origin = $("#p2p_markup_origin").val();
    var p2p_markup_destination = $("#p2p_markup_destination").val();
    var p2p_markup_value = $("#p2p_markup_value").val();
    $.ajax({
      url: ajaxurl,
      type: "post",
      data: {
        action: "ajax_save_wpcptpm_markup",
        p2p_markup_service: p2p_markup_service,
        p2p_markup_origin: p2p_markup_origin,
        p2p_markup_destination: p2p_markup_destination,
        p2p_markup_value: p2p_markup_value,
      },
      beforeSend: function () {
        $("body").append('<div class="wpc-loading">Loading...</div>');
      },
      success: function (response) {
        if (response) {
          $(".wpcptpm-markup-table table.markup-table tbody").prepend(
            '<tr class="tbl-data-' +
              response +
              '">' +
              '<td class="wpcptpm-td-id markup"><input type="checkbox" class="bulk_id" name="rate_bulk_action[]" value="' +
              response +
              '"></td>' +
              '<td class="wpcptpm-td-id markup">' +
              response +
              "</td>" +
              '<td class="wpcptpm-td-service markup">' +
              p2p_markup_service +
              "</td>" +
              '<td class="wpcptpm-td-origin markup">' +
              p2p_markup_origin +
              "</td>" +
              '<td class="wpcptpm-td-destination markup">' +
              p2p_markup_destination +
              "</td>" +
              '<td class="wpcptpm-td-value markup">' +
              p2p_markup_value +
              "</td>" +
              "<td>" +
              '<span class="dashicons dashicons-edit wpcptpm-edit edit-markup" data-section="markup" data-id="' +
              response +
              '"></span>' +
              '<span class="dashicons dashicons-trash wpcptpm-delete" data-section="markup" data-id="' +
              response +
              '"></span>' +
              "</td>" +
              "</tr>"
          );
        } else {
          alert("Something went wrong please reload the page ang try again.");
        }
        $("form.wpcptpm-add-markup-form").trigger("reset");
        $("body .wpc-loading").remove();
      },
    });
  });

  //DELETE DATA
  $("body").on("click", ".wpcptpm-delete", function (e) {
    e.preventDefault();
    var id = $(this).attr("data-id");
    var section = $(this).attr("data-section");
    var confirmDelete = confirm("Are you sure you want to delete this data?");
    if (confirmDelete) {
      $.ajax({
        url: ajaxurl,
        type: "post",
        data: {
          action: "ajax_delete_wpcptpm",
          id: id,
          section: section,
        },
        beforeSend: function () {
          $("body").append('<div class="wpc-loading">Loading...</div>');
        },
        success: function (response) {
          window.location.reload();
        },
      });
    }
  });
  // BULK ACTION
  $("body").on("click", ".wpcptpm-bulk-delete", function (e) {
    e.preventDefault();
    var id = [];
    var section = $(this).attr("data-section");
    var confirmDelete = confirm(
      "Are you sure you want to delete selected data?"
    );
    $.each($(".bulk_id:checked"), function () {
      id.push($(this).val());
    });
    if (confirmDelete) {
      $.ajax({
        url: ajaxurl,
        type: "post",
        data: {
          action: "wpcptpm_ajax_rate_bulk",
          id: id,
          section: section,
        },
        beforeSend: function () {
          $("body").append('<div class="wpc-loading">Loading...</div>');
        },
        success: function (data) {
          window.location.reload();
        },
      });
    }
  });

  //WPCSR UPDATE MARKUP MODAL
  $("body").on("click", ".edit-markup", function (e) {
    e.preventDefault();
    $("#markup-edit.modal").css("display", "block");
    var id = $(this).attr("data-id");
    $.ajax({
      url: ajaxurl,
      type: "post",
      data: {
        action: "get_markup_data",
        id: id,
      },
      beforeSend: function () {
        $("body").append('<div class="wpc-loading">Loading...</div>');
      },
      success: function (response) {
        $("#markup-edit.modal .modal-body form").html(response);
        $("body .wpc-loading").remove();
        load_json_data();
      },
    });
  });

  //UPDATE Markup
  $("#wpcptpm-update-markup").on("submit", function (e) {
    e.preventDefault();
    var p2p_markup_id = $("#wpcptpm_markup_id").val();
    var p2p_markup_service = $("#p2p_markup_service_update").val();
    var p2p_markup_origin = $("#p2p_markup_origin_update").val();
    var p2p_markup_destination = $("#p2p_markup_destination_update").val();
    var p2p_markup_value = $("#p2p_markup_value_update").val();

    $.ajax({
      url: ajaxurl,
      type: "post",
      data: {
        action: "ajax_update_wpcptpm_markup",
        p2p_markup_id: p2p_markup_id,
        p2p_markup_service: p2p_markup_service,
        p2p_markup_origin: p2p_markup_origin,
        p2p_markup_destination: p2p_markup_destination,
        p2p_markup_value: p2p_markup_value,
      },
      beforeSend: function () {
        $("body").append('<div class="wpc-loading">Loading...</div>');
      },
      success: function (response) {
        window.location.reload();
      },
    });
  });

  //WPCAUTO EXPORT LOCATION
  $("#wpcauto-export-markup").on("click", function (e) {
    e.preventDefault();
    $.ajax({
      url: ajaxurl,
      type: "post",
      data: {
        action: "export_markup",
      },
      beforeSend: function () {
        $("body").append('<div class="wpc-loading">Loading...</div>');
      },
      success: function (response) {
        window.location = response;
        $("body .wpc-loading").remove();
      },
    });
  });
});
