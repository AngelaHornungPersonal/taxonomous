(function ($) {
  let $formGroup, $bodyGroup;

  /**
   * ATTS array breakdown for js
   * [0]: present the taxonomy select filters (1: yes, 0: no) (our zero)
   * [1]: dark mode (1: yes, 0: no)
   * [2]: post type id (0: all)
   * [3-beyond]: taxonomy ids, any associated taxonomy not listed will appear with all its children
   */

  const init = function () {
    $formGroup = $('#form-group');
    $bodyGroup = $('#body-group');

    //show loader
    $('#posts-loader').removeClass('is-hidden');
    $('#posts-container').addClass('is-hidden').empty();

    getPostTypes();
    if (PRESENTATION != 0) {
      getTaxonomyTypes();
    } else {
      //calls getPosts after
      setEvents();
    }
  };

  /** Post Types Management **/
  const getPostTypes = function () {
    //console.log('getPostTypes');

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_posts',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'postId': POSTTYPE,
      }
    }, function (response) {
      if (response.success === true) {
        postTypeInit(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const postTypeInit = function (data) {
    //console.log('postTypeInit');

    //clear contents=
    $('#post-type-select').empty();

    if (data.length > 1) {
      $formGroup.append('<select id="post-type-select">' +
        '<option class=\'placeholder\' value="0" selected>Select A Post Type</option></select>');

      //set contents
      $.each(data, function (i, pType) {
        $('#post-type-select').append('<option value="' + pType.name + '">' + pType.name + '</option>');
      });

      $('#post-type-select').off('change').on('change', getPosts);
      if (data.length === 1) {
        $('#post-type-select option[value="' + data[0].name + '"]').attr('selected', 'selected');
        $('#post-type-select').trigger('change');
      }
    }
  };

  /** Taxonomy Management **/
  const getTaxonomyTypes = function () {
    //console.log('getTaxonomyTypes');

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_taxonomy',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'taxId': TAXONOMIES.split(','),
        'postId': POSTTYPE
      }
    }, function (response) {
      if (response.success === true) {
        $.each(response.data, function (i, tType) {
          getTaxonomies(tType);
        });
      } else {
        toastr.error(response.message);
      }
    });
  };

  const getTaxonomies = function (tType) {
    //console.log('getTaxonomies');

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_taxonomy',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'isTax': true,
        'taxType': tType.name
      }
    }, function (response) {
      if (response.success === true) {
        if (response.data.length > 1) {
          $formGroup.append('<div class="col-md-3" style="margin-top: 25px;"><select id="tax-select-' + tType.id + '" ' +
            'class="tax-select" style="' + ((DARKMODE !== 0) ? 'color: white; border-color: white;':'') + '">' +
            '<option class="placeholder" value="0" selected>Select ' + tType.name + '</option></select></div>');
        }

        $.each(response.data, function (i, tax) {
          $('#tax-select-' + tType.id).append('<option value="' + tax.term_id + '">' + tax.name + '</option>');
        });

        $('#tax-select-' + tType.id).off('change').on('change', getPosts);
        if (response.data.length === 1) {
          $('#tax-select-' + tType.id + ' option[value=' + response.data[0].term_id + ']').attr('selected', 'selected');
          $('#tax-select-' + tType.id).trigger('change');
        }
      } else {
        toastr.error(response.message);
      }
    });

    setEvents();
  };

  const setEvents = function () {
    //todo set grab post functions here
    //console.log('setEvents');

    getPosts();
  }

  /** Post Building Management **/
  const getPosts = function () {
    //console.log('getPosts');

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_posts',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        isPost: true,
        taxonomyId: $('.tax-select').map(function() {
          return (($(this).val() !== '0') ? $(this).val():null);
        }).get(),
        postType: $('.post-select').map(function() {
          return (($(this).val() !== '0') ? $(this).val():POSTTYPE);
        }).get(),
      }
    }, function (response) {
      if (response.success === true) {
        buildPosts(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const buildPosts = function (posts) {
    //console.log('buildPosts');

    $bodyGroup.empty();
    if (posts.length < 1) {
      $bodyGroup.append("No posts found.");
    } else {
      $.each(posts, function (i, post) {
        if (post[1].length >= 1) {
          $bodyGroup.append(
            '<div class="col-md-3" style="margin-top: 25px;">' +
            '<div style="text-align: center;">' +
            '<a href="' + post[0][0].guid + '"><img src="' + post[1][0].guid + '" alt="..." style="height: 300px; border-radius: 15px;"></a>' +
            '</div>' +
            '</br><a href="' + post[0][0].guid + '" style="' + ((DARKMODE !== 0) ?
              'color: white;':'color: black;') + '"><h3 style="' + ((DARKMODE !== 0) ?
              'color: white;':'color: black;') + ' text-align: center;">' + post[0][0].post_title + '</h3></a>' +
            '</div>'
          );
        }
      });
    }

    $('#posts-loader').fadeOut(200);
  }

  $(document).ready(init);
})(jQuery);