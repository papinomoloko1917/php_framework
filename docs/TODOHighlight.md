<!--В глобальный settings.json добавь-->
{
  "semantic_tokens": "combined",

  "global_lsp_settings": {
    "semantic_token_rules": [
      {
        "token_type": "keyword",
        "token_modifiers": ["todo"],
        "foreground_color": "#000000",
        "background_color": "#FF8C00",
        "font_weight": "bold"
      }
    ]
  }
}
