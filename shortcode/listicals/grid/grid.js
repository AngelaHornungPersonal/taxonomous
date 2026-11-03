(function ($) {
  let $formGroup, $bodyGroup;

  /*
   * if post types are defined, then we don't reach beyond the provided array
   * if taxonomy types are defined, then we don't reach beyond the provided array
   * post type(s) if any and taxonomies if any will be sent to grab posts
   */

  const init = function () {
    $formGroup = $('#form-group');
    $bodyGroup = $('#body-group');

    //show loader
    $('#posts-loader').removeClass('is-hidden');
    $('#posts-container').addClass('is-hidden').empty();

    //temporary
    $('#posts-loader').fadeOut(200);

    //don't load select content if we're not presenting the select boxes
    ((FILTERS == 0) ? getPosts():getPostTypes());
  };

  /** Post Types Management **/
  const getPostTypes = function () {
    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_post_types',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'postTypes': POSTTYPES,  //even if not 0, we can grab the exact post types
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
    $formGroup.append('<div class="col-md-3" style="margin-top: 25px;"><select id="post-type-select" class="is-hidden">' +
      '<option class=\'placeholder\' value="0" selected>Select A Post Type</option></select></div>');

    //if only one or fewer options, no need for select
    if (data.length >= 1) {
      $.each(data, function(key, pType){
        $('#post-type-select').append('<option value="' + pType.name + '" ' + ((data.length == 1) ? 'selected':'') + '>' + pType.name + '</option>');
      });

      if (data.length > 1) {
        //present and set triggers
        $('#post-type-select').removeClass('is-hidden');
        $('#post-type-select').off('change').on('change', getPosts);
      }
    }

    getTaxonomyTypes();
  };

  //working here

  /** Taxonomy Management **/
  const getTaxonomyTypes = function () {
    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_taxonomy_type',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'taxonomyTypes': TAXONOMYTYPES,
        'postTypes': POSTTYPES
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
    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_taxonomy',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        'taxType': tType.name
      }
    }, function (response) {
      if (response.success === true) {
        if (response.data.length > 1) {
          $formGroup.append('<div class="col-md-3" style="margin-top: 25px;"><select id="tax-select-' + tType.id + '" ' +
            'class="tax-select" style="' + ((DARKMODE !== 0) ? 'color: black;':'color: white; border-color: white;') + '">' +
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
  };

  /** Post Building Management **/
  const getPosts = function () {
    $('#post-type-select').map(function() {
      console.log(($(this).val() !== '0') ? $(this).val():0);
    }).get();

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_posts',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        /*
         * $(this).val() when called on a select returns the selected option
         *
         * if no taxonomy selected, 0 is ignored, meaning posts of all taxonomies
         * of taxonomy type associated will return
         *
         * if no post type selected, 0 is ignored, meaning all posts of all post
         * types are returned
         */

        //todo return TAXONOMYTYPES & POSTTYPES constants if no options selected
        taxonomies: $('.tax-select').map(function() {
          return (($(this).val() !== '0') ? $(this).val():0);
        }).get(),
        postType: $('#post-type-select').map(function() {
          return (($(this).val() !== '0') ? $(this).val():'');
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