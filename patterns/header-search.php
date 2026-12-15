<?php
/**
 * Title: Header search
 * Slug: arcadestoretheme/header-search
 * Inserter: no
 */
?>
<!-- wp:html -->
<form class="header-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
  <label class="header-search__label" for="header-search-input">Buscar produtos</label>

  <div class="header-search__field">
    <input
      id="header-search-input"
      class="header-search__input"
      type="search"
      name="s"
      placeholder="Buscar"
      value="<?php echo esc_attr(get_search_query()); ?>"
    >
    <input type="hidden" name="post_type" value="product">

    <button class="header-search__button" type="submit" aria-label="Buscar">
      <svg viewBox="0 0 1920 1920" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
        <path d="M790.588 1468.235c-373.722 0-677.647-303.924-677.647-677.647 0-373.722 303.925-677.647 677.647-677.647 373.723 0 677.647 303.925 677.647 677.647 0 373.723-303.924 677.647-677.647 677.647Zm596.781-160.715c120.396-138.692 193.807-319.285 193.807-516.932C1581.176 354.748 1226.428 0 790.588 0S0 354.748 0 790.588s354.748 790.588 790.588 790.588c197.647 0 378.24-73.411 516.932-193.807l516.028 516.142 79.963-79.963-516.142-516.028Z" fill-rule="evenodd"></path>
      </svg>
    </button>
  </div>
</form>
<!-- /wp:html -->
