{ pkgs ? import <nixpkgs> {} }:

let
  pe = pkgs.phpPackages;
in
pkgs.php.withExtensions (pe: pe.enabled ++ [ "mbstring" "iconv" "pdo" "pdo_pgsql" "gd" "xml" "ctype" "tokenizer" "fileinfo" ])
