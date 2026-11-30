(function ($) {
  let $formGroup, $bodyGroup;
  let selectedPosts, selectedTaxonomies, taxonomies='';

  const init = function () {
    $formGroup = $('#form-group');
    $bodyGroup = $('#body-group');

    //show loader
    $('#posts-loader').removeClass('is-hidden');
    $('#posts-container').addClass('is-hidden').empty();

    //temporary
    $('#posts-loader').fadeOut(200);

    //don't load select content if we're not presenting the select boxes
    ((FILTERS == 0) ? getPosts() : getPostTypes());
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
      $.each(data, function (key, pType) {
        $('#post-type-select').append('<option value="' + pType.id + '" ' + ((data.length == 1) ? 'selected' : '') + '>' + pType.name + '</option>');
      });

      if (data.length > 1) {
        //present and set triggers
        $('#post-type-select').removeClass('is-hidden');
        $('#post-type-select').off('change').on('change', getPosts);
      }
    }

    getTaxonomyTypes();
  };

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
        getTaxonomies(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const getTaxonomies = function (data) {
    const taxonomyArray = Array.isArray(data) ? data : Object.values(data);

    const requests = taxonomyArray.map(function (tType) {
      return new Promise(function (resolve) {
        $.get(TAX_AJAX.url, {
          action: 'tax_shortcode_taxonomy',
          _wpnonce: TAX_AJAX.nonce,
          data: {
            taxType: tType.name
          }
        }).done(function (response) {
            if (response.success === true) {
              const terms = response.data || [];

              if (terms.length > 0) {
                const selectId = 'tax-select-' + tType.id;
                const style = (DARKMODE !== 0) ? 'color: black;' : 'color: white; border-color: white;';
                const $col = $('<div class="col-md-3" style="margin-top: 25px;"></div>');
                const $select = $('<select>', {
                  id: selectId,
                  class: 'tax-select',
                  style: style
                });

                if (terms.length > 1) {
                  $select.append(
                    '<option class="placeholder" value="0" selected>Select ' + tType.name + '</option>'
                  );
                }

                $.each(terms, function (i, tax) {
                  taxonomies += tax.term_id + ',';
                  $select.append(
                    $('<option>', {
                      value: tax.term_id,
                      text: tax.name
                    })
                  );
                });

                if (terms.length === 1) {
                  $select.val(terms[0].term_id);
                }

                $col.append($select);
                $formGroup.append($col);

                // Attach change listener after initial value is set so setup doesn't fire extra getPosts() calls
                $select.off('change').on('change', getPosts);
              }
            } else {
              toastr.error(response.message);
            }
          }).fail(function () {
            toastr.error('Failed to load ' + tType.name);
          }).always(function () {
            resolve();
          });
      });
    });

    Promise.all(requests).then(function () {
      getPosts();
    });
  };

  /** Post Building Management **/
  const getPosts = function () {
    /* No selected posts will load in all custom post types
     * No selected taxonomies will rely on post types to filter content
     * -> post types filter incoming taxonomy types
     * todo set up function which removes terms from posts if a taxonomy type relationship is broken
     * todo set up taxonomy type filtering based on post type
     */

    //none selected, grab set types, if 0 server grabs all custom registered types
    selectedPosts = $('#post-type-select').map(function () {
      return (($(this).val() !== '0') ? $(this).val() : 0);
    }).get().toString();

    //none selected, then we rely on post type to limit our post return
    selectedTaxonomies = $('.tax-select').map(function () {
      return (($(this).val() !== '0') ? $(this).val() : 0);
    }).get().toString();

    $.get(TAX_AJAX.url, {
      action: 'tax_shortcode_posts',
      _wpnonce: TAX_AJAX.nonce,
      data: {
        taxonomies: (parseInt(selectedTaxonomies) === 0) ? TAXONOMYTYPES:selectedTaxonomies,
        tTypes: (parseInt(selectedTaxonomies) === 0),
        posts: (parseInt(selectedPosts) === 0) ? POSTTYPES:selectedPosts
      }
    }, function (response) {
      if (response.success === true) {
        //buildPosts(response.data);
      } else {
        toastr.error(response.message);
      }
    });
  };

  const buildPosts = function (posts) {
    $bodyGroup.empty();
    if (posts.length < 1) {
      $bodyGroup.append('No posts found.');
    } else {
      $.each(posts, function (i, post) {
        if (post[1].length >= 1) {
          $bodyGroup.append(
            '<div class="col-md-3" style="margin-top: 25px;">' +
            '<div style="text-align: center;">' +
            '<a href="' + post[0][0].guid + '"><img src="' + post[1][0].guid + '" alt="..." style="height: 300px; border-radius: 15px;"></a>' +
            '</div>' +
            '</br><a href="' + post[0][0].guid + '" style="' + ((DARKMODE !== 0) ?
              'color: white;' : 'color: black;') + '"><h3 style="' + ((DARKMODE !== 0) ?
              'color: white;' : 'color: black;') + ' text-align: center;">' + post[0][0].post_title + '</h3></a>' +
            '</div>'
          );
        }
      });
    }

    $('#posts-loader').fadeOut(200);
  };

  $(document).ready(init);
})(jQuery);