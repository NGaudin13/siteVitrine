# =========================================================
# FICHIER : siteVitrine/tests/test_linkedin.py
# Lien LinkedIn modifiable depuis l'admin (Admin general).
#   - champ visible dans l'admin
#   - icone ABSENTE du site quand le champ est vide
#   - icone presente, avec le bon lien, quand il est rempli
#   - liens refuses : http, javascript:, autre domaine
# Chaque test remet TOUJOURS la valeur d'origine (bloc finally).
# =========================================================

from contextlib import contextmanager

import pytest
from bs4 import BeautifulSoup

from conftest import envoyer_formulaire, lire_formulaire, url

pytestmark = pytest.mark.admin

LIEN_VALIDE = "https://www.linkedin.com/company/oflabim/"
PAGES_AVEC_ICONE = ["accueil", "contact"]   # header + footer sont sur toutes les pages


@contextmanager
def _linkedin(admin, valeur: str):
    """Envoie `valeur` dans le champ LinkedIn, puis restaure l'original."""
    origine = lire_formulaire(admin.get(url("adminDashboard"), timeout=10).text)
    try:
        yield envoyer_formulaire(admin, "adminDashboard", {**origine, "linkedin_url": valeur})
    finally:
        envoyer_formulaire(admin, "adminDashboard", origine)


def _liens_linkedin(client, page: str):
    soup = BeautifulSoup(client.get(url(page), timeout=10).text, "html.parser")
    return [i.find_parent("a") for i in soup.select("i.fa-linkedin-in")]


def test_champ_linkedin_visible_dans_l_admin(admin):
    soup = BeautifulSoup(admin.get(url("adminDashboard"), timeout=10).text, "html.parser")

    assert soup.find("input", {"name": "linkedin_url"}) is not None


@pytest.mark.parametrize("page", PAGES_AVEC_ICONE)
def test_icone_absente_si_champ_vide(admin, page):
    with _linkedin(admin, ""):
        assert _liens_linkedin(admin, page) == []


@pytest.mark.parametrize("page", PAGES_AVEC_ICONE)
def test_icone_affichee_avec_le_lien_si_champ_rempli(admin, page):
    avant = len(_liens_linkedin(admin, page))
    with _linkedin(admin, LIEN_VALIDE):
        liens = _liens_linkedin(admin, page)

        assert len(liens) == 2                       # barre du haut + footer
        for lien in liens:
            assert lien["href"] == LIEN_VALIDE
            assert lien["target"] == "_blank"
            assert "noopener" in lien["rel"]

    assert len(_liens_linkedin(admin, page)) == avant   # valeur d'origine restauree


@pytest.mark.parametrize("lien", [
    "http://www.linkedin.com/company/oflabim/",   # pas en https
    "javascript:alert(1)",                        # injection
    "https://exemple.com/oflabim",                # autre site
    "https://linkedin.com.pirate.fr/oflabim",     # faux domaine
])
def test_lien_invalide_refuse_et_non_affiche(admin, lien):
    with _linkedin(admin, lien) as reponse:
        assert "alert-danger" in reponse.text
        assert lien not in admin.get(url("accueil"), timeout=10).text