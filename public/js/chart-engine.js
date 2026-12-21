(() => {
  const svgElement = (name, attributes, text) => {
    const element = document.createElementNS("http://www.w3.org/2000/svg", name);
    Object.entries(attributes || {}).forEach(([key, value]) => {
      element.setAttribute(key, value);
    });
    if (text) element.textContent = text;
    return element;
  };

  window.DashboardCharts = {
    initialize() {
      const chartNote = () => {
        const note = document.createElement("p");
        note.textContent = "Illustrative chart; this static copy has no live data.";
        note.style.cssText =
          "margin:.25rem 0 0;color:#637381;font:400 .75rem/1.4 system-ui,sans-serif";
        return note;
      };

      const renderSparkline = (slot, index) => {
        const values = [18, 30, 24, 42, 34, 50, 39, 62].map((value, point) =>
          Math.min(92, value + ((index + point * 3) % 17)),
        );
        const points = values.map(
          (value, point) => `${point * 11},${26 - (value / 100) * 22}`,
        );
        const svg = svgElement("svg", {
          viewBox: "0 0 78 28",
          role: "img",
          "aria-label": "Illustrative trend",
          style: "display:block;width:100%;height:100%;overflow:visible",
        });
        svg.appendChild(
          svgElement("polyline", {
            points: points.join(" "),
            fill: "none",
            stroke: "#00a76f",
            "stroke-width": "2",
            "stroke-linecap": "round",
            "stroke-linejoin": "round",
          }),
        );
        slot.replaceChildren(svg);
      };

      const renderLineChart = (slot, title, index, range = null) => {
        const rangeSeries = {
          "12-months": [34, 48, 41, 58, 52, 72, 63, 79, 70, 91, 82, 96],
          "30-days": [28, 39, 45, 34, 52, 61, 57, 73, 65, 81, 76, 92],
          "7-days": [24, 36, 31, 55, 47, 63, 58],
          "24-hours": [18, 28, 24, 44, 37, 53, 48, 66, 59, 73, 67, 86],
        };
        const values =
          rangeSeries[range] ||
          [34, 48, 41, 58, 52, 72, 63, 79, 70, 91, 82, 96].map((value, point) =>
            Math.max(12, Math.min(96, value + ((index + point * 5) % 13) - 6)),
          );
        const isProfitMarginChart = slot.hasAttribute("data-profit-chart");
        slot.dataset.chartIndex = String(index);
        const width = 680;
        const height = 250;
        const left = 44;
        const right = 18;
        const top = 18;
        const bottom = 34;
        const plotWidth = width - left - right;
        const plotHeight = height - top - bottom;
        const coordinates = values.map((value, point) => ({
          x: left + (plotWidth * point) / (values.length - 1),
          y: top + plotHeight * (1 - value / 100),
        }));
        const linePath = coordinates
          .map((point, index) => `${index ? "L" : "M"}${point.x},${point.y}`)
          .join(" ");
        const areaPath =
          `${linePath} L${coordinates[coordinates.length - 1].x},${top + plotHeight}` +
          ` L${coordinates[0].x},${top + plotHeight} Z`;
        const svg = svgElement("svg", {
          viewBox: `0 0 ${width} ${height}`,
          preserveAspectRatio: "none",
          role: "img",
          "aria-label": `${title || "Dashboard"} illustrative trend chart`,
          style: isProfitMarginChart
            ? "display:block;width:100%;min-height:0"
            : "display:block;width:100%;height:auto;max-height:250px;min-height:0",
        });
        const defs = svgElement("defs");
        const gradient = svgElement("linearGradient", {
          id: `chart-fill-${index}`,
          x1: "0",
          x2: "0",
          y1: "0",
          y2: "1",
        });
        gradient.append(
          svgElement("stop", {
            offset: "0%",
            "stop-color": "#00a76f",
            "stop-opacity": ".22",
          }),
          svgElement("stop", {
            offset: "100%",
            "stop-color": "#00a76f",
            "stop-opacity": "0",
          }),
        );
        defs.appendChild(gradient);
        svg.appendChild(defs);

        [0, 25, 50, 75, 100].forEach((value) => {
          const y = top + plotHeight * (1 - value / 100);
          svg.appendChild(
            svgElement("line", {
              x1: left,
              x2: width - right,
              y1: y,
              y2: y,
              stroke: "#e9edf2",
              "stroke-width": "1",
            }),
          );
          svg.appendChild(
            svgElement(
              "text",
              {
                x: left - 10,
                y: y + 4,
                "text-anchor": "end",
                fill: "#919eab",
                "font-size": "10",
                "font-family": "system-ui,sans-serif",
              },
              `${value}%`,
            ),
          );
        });

        svg.appendChild(
          svgElement("path", {
            d: areaPath,
            fill: `url(#chart-fill-${index})`,
          }),
        );
        svg.appendChild(
          svgElement("path", {
            d: linePath,
            fill: "none",
            stroke: "#00a76f",
            "stroke-width": "3",
            "stroke-linecap": "round",
            "stroke-linejoin": "round",
          }),
        );
        coordinates.forEach((point) => {
          svg.appendChild(
            svgElement("circle", {
              cx: point.x,
              cy: point.y,
              r: "2.5",
              fill: "#fff",
              stroke: "#00a76f",
              "stroke-width": "2",
            }),
          );
        });
        slot.replaceChildren(svg, chartNote());
      };

      const renderDonut = (slot, card, title) => {
        const rows = Array.from(
          card.querySelectorAll("div.flex.items-center.justify-between.text-sm"),
        )
          .map((row, index) => {
            const dot = row.querySelector("span[style*='background']");
            const number = row.textContent.match(/(\d[\d,]*)\s*$/);
            return {
              value: number ? Number(number[1].replace(/,/g, "")) : 0,
              color: dot ? getComputedStyle(dot).backgroundColor : "#00a76f",
              index,
            };
          })
          .filter((row) => row.value > 0);

        if (!rows.length) {
          renderLineChart(slot, title, 0);
          return;
        }

        const total = rows.reduce((sum, row) => sum + row.value, 0);
        const radius = 68;
        const circumference = 2 * Math.PI * radius;
        let offset = 0;
        const svg = svgElement("svg", {
          viewBox: "0 0 220 220",
          role: "img",
          "aria-label": `${title} illustrative breakdown`,
          style: "display:block;width:min(100%,260px);height:auto",
        });
        rows.forEach((row) => {
          const segment = (row.value / total) * circumference;
          svg.appendChild(
            svgElement("circle", {
              cx: "110",
              cy: "110",
              r: radius,
              fill: "none",
              stroke: row.color,
              "stroke-width": "24",
              "stroke-dasharray": `${segment} ${circumference - segment}`,
              "stroke-dashoffset": -offset,
              transform: "rotate(-90 110 110)",
            }),
          );
          offset += segment;
        });
        svg.append(
          svgElement(
            "text",
            {
              x: "110",
              y: "106",
              "text-anchor": "middle",
              fill: "#212b36",
              "font-size": "24",
              "font-weight": "700",
              "font-family": "system-ui,sans-serif",
            },
            String(total),
          ),
          svgElement(
            "text",
            {
              x: "110",
              y: "128",
              "text-anchor": "middle",
              fill: "#637381",
              "font-size": "11",
              "font-family": "system-ui,sans-serif",
            },
            "orders",
          ),
        );
        slot.replaceChildren(svg, chartNote());
      };

      document
        .querySelectorAll("[data-chart-placeholder]")
        .forEach((placeholder, index) => {
          const slot = placeholder.parentElement;
          if (!slot) {
            return;
          }

          const className =
            typeof slot.className === "string" ? slot.className : "";
          const card = slot.closest(".bg-white.border");
          const title =
            card && card.querySelector("h3")
              ? card.querySelector("h3").textContent.trim()
              : "Dashboard";

          if (
            className.includes("max-w-[80px]") ||
            className.includes("w-20 h-7.5") ||
            className.includes("w-13 h-13") ||
            className.includes("w-28 h-12.5") ||
            className.includes("h-12 w-20")
          ) {
            renderSparkline(slot, index);
          } else if (
            className.includes("h-[300px]") ||
            className.includes("pt-4 sm:pt-6") ||
            className.includes("-ml-5 -mb-5") ||
            slot.id === "chart"
          ) {
            renderLineChart(
              slot,
              title,
              index,
              slot.hasAttribute("data-profit-chart") ? "12-months" : null,
            );
          } else if (
            slot.parentElement &&
            slot.parentElement.className.includes("md:w-1/2")
          ) {
            renderDonut(slot, card || document, title);
          }
        });

      document.querySelectorAll("[data-profit-range]").forEach((button) => {
        button.addEventListener("click", () => {
          const section = button.closest("[data-profit-margin]");
          const slot = section && section.querySelector("[data-profit-chart]");
          if (!section || !slot) {
            return;
          }

          section.querySelectorAll("[data-profit-range]").forEach((rangeButton) => {
            const active = rangeButton === button;
            rangeButton.classList.toggle("bg-gray-100", active);
            rangeButton.classList.toggle("text-light-primary-text", active);
            rangeButton.classList.toggle("bg-white", !active);
            rangeButton.classList.toggle("text-light-disabled-text", !active);
            rangeButton.setAttribute("aria-pressed", String(active));
          });

          renderLineChart(
            slot,
            "Profit margin",
            Number(slot.dataset.chartIndex || 0),
            button.dataset.profitRange,
          );
        });
      });

    },
  };
})();
